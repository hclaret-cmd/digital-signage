<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use App\Models\Playlist;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::all();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        $playlists = Playlist::all();
        return view('admin.slides.create', compact('playlists'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:image,video',
            'content' => 'required|string',
            'duration' => 'required|integer|min:1',
            'playlist_id' => 'required|exists:playlists,id',
        ]);

        Slide::create($validated);

        return redirect()->route('admin.slides.index')->with('success', 'Slide created successfully.');
    }

    public function edit(Slide $slide)
    {
        $playlists = Playlist::all();
        return view('admin.slides.edit', compact('slide', 'playlists'));
    }

    public function update(Request $request, Slide $slide)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:image,video',
            'content' => 'required|string',
            'duration' => 'required|integer|min:1',
            'playlist_id' => 'required|exists:playlists,id',
        ]);

        $slide->update($validated);

        return redirect()->route('admin.slides.index')->with('success', 'Slide updated successfully.');
    }

    public function destroy(Slide $slide)
    {
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Slide deleted successfully.');
    }
}
