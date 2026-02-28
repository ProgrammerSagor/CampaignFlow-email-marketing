@extends('layouts.main')

@section('title', 'Edit Email Template')

@section('content')
<div class="max-w-5xl p-4 mx-auto md:p-6">

    <div class="flex flex-col gap-3 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
                Edit Email Template
            </h1>
            <p class="text-sm text-gray-500">
                Update your existing email template.
            </p>
        </div>

        <a href="{{ route('templates.index') }}"
           class="px-4 py-2 text-sm text-center text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
            ← Back to Templates
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 mb-4 text-red-700 bg-red-100 border border-red-300 rounded-lg">
            <ul class="pl-5 text-sm list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="p-6 bg-white shadow-xl rounded-2xl">

        <form action="{{ route('templates.update', $template->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Template Name *
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $template->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('name') border-red-500 @enderror">

                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Email Subject *
                </label>
                <input type="text"
                       name="subject"
                       value="{{ old('subject', $template->subject) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('subject') border-red-500 @enderror">

                @error('subject')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Email Body *
                </label>
                <textarea name="body"
                          rows="10"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('body') border-red-500 @enderror">{{ old('body', $template->body) }}</textarea>

                @error('body')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            @if($template->thumbnail)
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Current Thumbnail
                </label>

                <img src="{{ asset('storage/' . $template->thumbnail) }}"
                     class="object-cover w-40 h-40 mb-3 rounded-lg shadow">

                <p class="text-xs text-gray-500">
                    Upload a new image to replace this one.
                </p>
            </div>
            @endif

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Change Thumbnail
                </label>

                <input type="file"
                       name="thumbnail"
                       accept="image/*"
                       onchange="previewImage(event)"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('thumbnail') border-red-500 @enderror">

                @error('thumbnail')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

                <div class="mt-4">
                    <img id="preview" class="hidden object-cover w-40 h-40 rounded-lg shadow">
                </div>
            </div>

            <div class="flex flex-col justify-end gap-3 pt-4 md:flex-row">
                <a href="{{ route('templates.index') }}"
                   class="px-5 py-2 text-center text-gray-600 transition border border-gray-300 rounded-lg hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 text-white transition rounded-lg shadow bg-primary hover:opacity-90">
                    Update Template
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.classList.remove('hidden');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection