@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manage Slides</h1>
    <a href="{{ route('admin.slides.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow-lg transition">
        + Add New Slide
    </a>
</div>

<div class="bg-white shadow-xl rounded-lg overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-200 text-gray-700 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left">Title</th>
                <th class="py-3 px-6 text-left">Type</th>
                <th class="py-3 px-6 text-left">Duration</th>
                <th class="py-3 px-6 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            @foreach($slides as $slide)
            <tr class="border-b border-gray-200 hover:bg-gray-100 transition">
                <td class="py-3 px-6 text-left whitespace-nowrap font-medium">{{ $slide->title }}</td>
                <td class="py-3 px-6 text-left">
                    <span class="{{ $slide->type == 'video' ? 'bg-purple-200 text-purple-700' : 'bg-green-200 text-green-700' }} py-1 px-3 rounded-full text-xs font-bold uppercase">
                        {{ $slide->type }}
                    </span>
                </td>
                <td class="py-3 px-6 text-left">{{ $slide->duration }}s</td>
                <td class="py-3 px-6 text-center flex justify-center space-x-2">
                    <a href="{{ route('admin.slides.edit', $slide) }}" class="bg-blue-500 hover:bg-blue-600 text-white py-1 px-3 rounded text-xs transition">Edit</a>
                    <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-xs transition">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
