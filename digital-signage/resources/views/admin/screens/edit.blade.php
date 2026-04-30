@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Edit Screen: {{ $screen->name }}</h1>

    <form action="{{ route('admin.screens.update', $screen) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-bold mb-2">Screen Name</label>
            <input type="text" name="name" value="{{ old('name', $screen->name) }}" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">Location</label>
            <input type="text" name="location" value="{{ old('location', $screen->location) }}" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">Assign Playlist</label>
            <select name="playlist_id" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">No Playlist</option>
                @foreach($playlists as $playlist)
                    <option value="{{ $playlist->id }}" {{ old('playlist_id', $screen->playlist_id) == $playlist->id ? 'selected' : '' }}>{{ $playlist->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $screen->is_active) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
            <label class="ml-2 block text-sm text-gray-900 font-bold">Screen is active</label>
        </div>

        <div class="pt-4 flex items-center space-x-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
                Update Screen
            </button>
            <a href="{{ route('admin.screens.index') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
        </div>
    </form>
</div>
@endsection
