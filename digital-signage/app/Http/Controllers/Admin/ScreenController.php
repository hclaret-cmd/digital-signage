<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Playlist;
use Illuminate\Http\Request;

class ScreenController extends Controller
{
    public function index()
    {
        $screens = Screen::all();
        return view('admin.screens.index', compact('screens'));
    }

    public function create()
    {
        $playlists = Playlist::all();
        return view('admin.screens.create', compact('playlists'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'playlist_id' => 'nullable|exists:playlists,id',
            'is_active' => 'boolean',
        ]);

        // Add slug generation if it's required by your model
        $validated['slug'] = str($request->name)->slug();

        Screen::create($validated);

        return redirect()->route('admin.screens.index')->with('success', 'Screen created successfully.');
    }

    public function edit(Screen $screen)
    {
        $playlists = Playlist::all();
        return view('admin.screens.edit', compact('screen', 'playlists'));
    }

    public function update(Request $request, Screen $screen)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'playlist_id' => 'nullable|exists:playlists,id',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['slug'] = str($request->name)->slug();

        $screen->update($validated);

        return redirect()->route('admin.screens.index')->with('success', 'Screen updated successfully.');
    }

    public function destroy(Screen $screen)
    {
        $screen->delete();
        return redirect()->route('admin.screens.index')->with('success', 'Screen deleted successfully.');
    }
}
