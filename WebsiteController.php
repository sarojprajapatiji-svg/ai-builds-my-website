<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Website;
use App\Models\WebsiteSection;
use App\Services\PythonAiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
    public function generate(Business $business, PythonAiClient $generator) {
        $evidence = $this->evidence($business);
        $result = $generator->generate($business->toArray(), $evidence);
        $website = $business->websites()->create(['title' => $business->name, 'slug' => Str::slug($business->name) . '-' . Str::lower(Str::random(5)), 'status' => 'draft']);
        $this->saveSections($website, $result['sections'] ?? []);
        return redirect()->route('websites.edit', $business)->with('success', 'Website draft generated. Review every section before publishing.');
    }

    public function edit(Business $business) {
        $website = $business->websites()->latest()->with('sections')->firstOrFail();
        return view('websites.studio', compact('business','website'));
    }

    public function updateSection(Request $request, Website $website, WebsiteSection $section) {
        abort_unless($section->website_id === $website->id, 404);
        $data = $request->validate(['heading' => ['nullable','string','max:180'], 'content' => ['required','string','max:12000']]);
        $section->update($data);
        return back()->with('success', 'Section saved.');
    }

    public function regenerateSection(Website $website, WebsiteSection $section, PythonAiClient $generator) {
        abort_unless($section->website_id === $website->id, 404);
        $business = $website->business;
        $result = $generator->generate($business->toArray(), $this->evidence($business), $section->section_key);
        foreach (($result['sections'] ?? []) as $item) {
            if (($item['key'] ?? null) === $section->section_key) {
                $section->update(['heading' => $item['heading'] ?? $section->heading, 'content' => $item['body'] ?? $section->content]);
            }
        }
        return back()->with('success', 'Section regenerated as a draft. Review before publishing.');
    }

    public function publish(Website $website) {
        $missing = $website->sections()->where('content', 'like', '%Owner input required%')->exists();
        if ($missing) return back()->withErrors(['publish' => 'Some sections still need owner input. Complete or remove placeholders before publishing.']);
        $website->update(['status' => 'published', 'published_at' => now()]);
        return back()->with('success', 'Website published.')->with('public_url', route('websites.public', $website->slug));
    }

    public function publicShow(string $slug) {
        $website = Website::where('slug', $slug)->where('status', 'published')->with(['business','sections'])->firstOrFail();
        return view('websites.public', compact('website'));
    }

    private function evidence(Business $business): string {
        $business->load(['sources','documents']);
        $parts = ['Owner-provided description: ' . ($business->description ?? 'Not provided')];
        foreach ($business->sources as $source) if ($source->content) $parts[] = 'Source (' . $source->type . ' / ' . $source->label . '): ' . $source->content;
        foreach ($business->documents as $doc) if ($doc->extracted_text) $parts[] = 'Uploaded file (' . $doc->original_name . '): ' . $doc->extracted_text;
        return implode("\n\n", $parts);
    }

    private function saveSections(Website $website, array $sections): void {
        foreach ($sections as $index => $section) {
            $key = $section['key'] ?? 'section_' . $index;
            $website->sections()->create([
                'section_key' => $key, 'heading' => $section['heading'] ?? ucfirst($key),
                'content' => $section['body'] ?? '[Owner input required]',
                'sort_order' => $index
            ]);
        }
    }
}
