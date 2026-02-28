@extends('layouts.main')

@section('title', 'Email Templates')

@section('content')
    <div class="p-4 md:p-6">

        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
                    Email Templates
                </h1>
                <p class="text-sm text-gray-500">
                    Total Templates: {{ $templates->count() }}
                </p>
            </div>

            <a href="{{ route('templates.create') }}"
                class="inline-block px-4 py-2 text-white transition rounded-lg shadow bg-primary hover:opacity-90">
                + Create Template
            </a>
        </div>




        <div class="overflow-hidden bg-white shadow-xl rounded-2xl">

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 font-semibold text-left text-gray-600">#</th>
                            <th class="px-6 py-3 font-semibold text-left text-gray-600">image</th>
                            <th class="px-6 py-3 font-semibold text-left text-gray-600">Title</th>
                            <th class="px-6 py-3 font-semibold text-left text-gray-600">Subject</th>
                            <th class="px-6 py-3 font-semibold text-left text-gray-600">Created</th>
                            <th class="px-6 py-3 font-semibold text-center text-gray-600">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($templates as $template)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    @if (!empty($template->thumbnail))
                                        <img src="{{ asset('storage/' . $template->thumbnail) }}" class="w-20 rounded-md"
                                            alt="">
                                    @else
                                        N/A
                                    @endif
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $template->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $template->subject }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $template->created_at->format('d M Y') }}
                                </td>

                                <td class="flex px-6 py-4 space-x-3 text-center">
                                    <a href="{{ route('templates.edit', $template->id) }}"
                                        class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('templates.destroy', $template->id) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                                    No templates found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>
@endsection
