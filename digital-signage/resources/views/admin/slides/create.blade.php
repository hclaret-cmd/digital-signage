@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ isset($slide) ? 'Edit Slide' : 'Create New Slide' }}</h1>

        <form action="{{ isset($slide) ? route('admin.slides.update', $slide) : route('admin.slides.store') }}" method="POST">
            @csrf
            @if(isset($slide)) @method('PUT') @endif

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $slide->title ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="type">Type</label>
                <select name="type" id="type" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="image" {{ (old('type', $slide->type ?? '') == 'image') ? 'selected' : '' }}>Image</option>
                    <option value="video" {{ (old('type', $slide->type ?? '') == 'video') ? 'selected' : '' }}>Video</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="content">Content URL</label>
                <input type="url" name="content" id="content" value="{{ old('content', $slide->content ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://example.com/image.jpg" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="duration">Duration (seconds)</label>
                <input type="number" name="duration" id="duration" value="{{ old('duration', $slide->duration ?? 10) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" min="1" required>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition duration-300">
                    {{ isset($slide) ? 'Update Slide' : 'Create Slide' }}
                </button>
                <a href="{{ route('admin.slides.index') }}" class="text-gray-600 hover:text-gray-800 transition duration-300">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
