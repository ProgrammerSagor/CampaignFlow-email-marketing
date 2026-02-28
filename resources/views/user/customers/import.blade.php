@extends('layouts.main')

@section('title', 'Import Customers')

@section('content')
    <div class="max-w-4xl p-4 mx-auto md:p-6">

        <div class="flex flex-col gap-3 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
                    Import Customers (JSON)
                </h1>
                <p class="text-sm text-gray-500">
                    Upload a JSON file to bulk import customers.
                </p>
            </div>

            <a href="{{ route('customers.index') }}"
                class="px-4 py-2 text-sm text-center text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                ← Back to List
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 mb-4 text-green-700 bg-green-100 border border-green-300 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 mb-4 text-red-700 bg-red-100 border border-red-300 rounded-lg">
                <ul class="pl-5 text-sm list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="p-6 bg-white shadow-xl rounded-2xl">

            <form action="{{ route('customers.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Upload JSON File *
                    </label>

                    <input type="file" name="json_file" accept=".json"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('json_file') border-red-500 @enderror">

                    <p class="mt-2 text-xs text-gray-500">
                        File must be in JSON format. Max recommended size: 5MB.
                    </p>

                    @error('json_file')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-4 text-sm text-gray-600 border border-gray-200 rounded-lg bg-gray-50">
                    <p class="mb-2 font-semibold">Expected JSON Format:</p>
                    <pre class="overflow-x-auto text-xs">
                        [
                        {
                            "name": "Liam jenkins",
                            "email": "liam@example.com",
                            "phone": "01700000000"
                        },
                        {
                            "name": "lywis coster",
                            "email": "lywis@example.com",
                            "phone": "01800000000"
                        }
                        ]
                    </pre>
                </div>

                <div class="flex flex-col justify-end gap-3 pt-4 md:flex-row">
                    <a href="{{ route('customers.index') }}"
                        class="px-5 py-2 text-center text-gray-600 transition border border-gray-300 rounded-lg hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-6 py-2 text-white transition rounded-lg shadow bg-primary hover:opacity-90">
                        Import Customers
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection
