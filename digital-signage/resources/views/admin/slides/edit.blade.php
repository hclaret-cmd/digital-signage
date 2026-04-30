@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-4">Edit Slide: {{ $slide->title }}</h1>

    <form action="{{ route('admin.slides.update', $slide) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-bold mb-2">Title</label>
            <input type="text" name="title" value="{{ old('title', $slide->title) }}" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">Type</label>
            <select name="type" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                <option value="image" {{ old('type', $slide->type) == 'image' ? 'selected' : '' }}>Image</option>
                <option value="video" {{ old('type', $slide->type) == 'video' ? 'selected' : '' }}>Video</option>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">Content (URL or Text)</label>
            <textarea name="content" rows="3" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>{{ old('content', $slide->content) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Duration (seconds)</label>
                <input type="number" name="duration" value="{{ old('duration', $slide->duration) }}" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" min="1" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Playlist</label>
                <select name="playlist_id" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    @foreach($playlists as $playlist)
                        <option value="{{ $playlist->id }}" {{ old('playlist_id', $slide->playlist_id) == $playlist->id ? 'selected' : '' }}>{{ $playlist->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="pt-4 flex items-center space-x-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
                Update Slide
            </button>
            <a href="{{ route('admin.slides.index') }}" class="text-gray-500 hover:text-gray-700">Cancel</a>
        </div>
    </form>
</div>
@endsection
