<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $links = Link::with('user')->where('user_id', auth()->user()->id)->get();
        return view('links.index', compact('links'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('links.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request data
        $data = $request->validate([
            'titles' => 'required|array',
            'urls' => 'required|array',
            'icons' => 'nullable|array',
            'titles.*' => 'required|string|max:255',
            'urls.*' => 'required|url|max:255',
            'icons.*' => 'nullable|string|max:50',
        ]);

        // Get the authenticated user
        $user = auth()->user();

        // Create a link for each title and URL
        foreach ($data['titles'] as $index => $title) {
            Link::create([
                'title' => $title,
                'url' => $data['urls'][$index],
                'icon' => $data['icons'][$index] ?? 'fa-link',
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('links')->with('success', 'Links created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Link $link)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $link = LinK::findorfail($id);
        return view('links.edit', compact('link'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $link = LinK::findorfail($id);
        $data = $request->validate([
            'title' => 'required',
            'url' => 'required',
            'icon' => 'nullable|string|max:50',
        ]);
        $data['icon'] = $data['icon'] ?? 'fa-link';
        $link->update($data);
        return redirect()->route('links')->with('success', 'Link updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        auth()->user()->links()->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Link deleted successfully!');
    }
}
