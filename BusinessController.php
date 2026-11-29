<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index() {
        $businesses = Business::with('websites')->latest()->get();
        return view('dashboard', compact('businesses'));
    }
    public function create() { return view('businesses.create'); }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => ['required','string','max:150'], 'city' => ['required','string','max:100'],
            'description' => ['nullable','string','max:3000'], 'website_url' => ['nullable','url','max:255'],
            'instagram' => ['nullable','url'], 'facebook' => ['nullable','url'], 'google_listing_url' => ['nullable','url'],
        ]);
        $data['social_links'] = array_filter(['instagram' => $data['instagram'] ?? null, 'facebook' => $data['facebook'] ?? null]);
        unset($data['instagram'], $data['facebook']);
        $business = Business::create($data);
        $business->sources()->create(['type' => 'owner_input', 'label' => 'Business details supplied by owner', 'content' => $business->description, 'status' => 'provided']);
        return redirect()->route('businesses.show', $business)->with('success', 'Business profile created.');
    }
    public function show(Business $business) {
        $business->load(['documents','sources','websites.sections']);
        return view('businesses.show', compact('business'));
    }
}
