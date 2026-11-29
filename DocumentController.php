<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Services\DocumentTextExtractor;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function store(Request $request, Business $business, DocumentTextExtractor $extractor) {
        $request->validate(['file' => ['required','file','max:10240','mimes:pdf,jpg,jpeg,png,webp']]);
        $file = $request->file('file');
        $path = $file->store('business-documents/' . $business->id, 'public');
        $text = null;
        $status = 'stored';
        if ($file->getMimeType() === 'application/pdf') {
            try { $text = $extractor->extract(storage_path('app/public/' . $path), $file->getMimeType()); $status = $text ? 'extracted' : 'empty'; }
            catch (\Throwable $e) { $status = 'extraction_failed'; }
        }
        $document = $business->documents()->create([
            'original_name' => $file->getClientOriginalName(), 'path' => $path,
            'mime_type' => $file->getMimeType(), 'size' => $file->getSize(),
            'extracted_text' => $text, 'processing_status' => $status,
        ]);
        $business->sources()->create([
            'type' => 'uploaded_file', 'label' => $document->original_name,
            'content' => $text, 'status' => $status,
            'notes' => $text ? 'Text extracted from uploaded PDF; owner should verify accuracy.' : 'File stored. Text extraction is unavailable for this file type.'
        ]);
        return back()->with('success', 'File uploaded. Review extracted information before generation.');
    }
}
