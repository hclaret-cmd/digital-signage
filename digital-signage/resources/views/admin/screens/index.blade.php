@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manage Screens</h1>
    <a href="{{ route('admin.screens.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow-lg transition">
        + Register New Screen
    </a>
</div>

<div class="bg-white shadow-xl rounded-lg overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-200 text-gray-700 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left">Name</th>
                <th class="py-3 px-6 text-left">Location</th>
                <th class="py-3 px-6 text-left">Status</th>
                <th class="py-3 px-6 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            @foreach($screens as $screen)
            <tr class="border-b border-gray-200 hover:bg-gray-100 transition">
                <td class="py-3 px-6 text-left whitespace-nowrap font-medium">{{ $screen->name }}</td>
                <td class="py-3 px-6 text-left">{{ $screen->location }}</td>
                <td class="py-3 px-6 text-left">
                    <span class="{{ $screen->is_active ? 'bg-green-200 text-green-700' : 'bg-red-200 text-red-700' }} py-1 px-3 rounded-full text-xs font-bold uppercase">
                        {{ $screen->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="py-3 px-6 text-center flex justify-center space-x-2">
                    <a href="{{ route('admin.screens.edit', $screen) }}" class="bg-blue-500 hover:bg-blue-600 text-white py-1 px-3 rounded text-xs transition">Edit</a>
                    <form action="{{ route('admin.screens.destroy', $screen) }}" method="POST" onsubmit="return confirm('Delete this screen?')">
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
