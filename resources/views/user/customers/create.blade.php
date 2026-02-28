@extends('layouts.main')

@section('title', 'Create Customer')

@section('content')
<div class="max-w-4xl p-4 mx-auto md:p-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
            Create New Customer
        </h1>
        <p class="text-sm text-gray-500">
            Fill in the information below to add a new customer.
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-green-700 bg-green-100 border border-green-300 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-6 bg-white shadow-lg rounded-2xl">

        <form action="{{ route('customers.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Customer Name *
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('name') border-red-500 @enderror"
                       placeholder="Enter customer name">

                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Email Address *
                </label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('email') border-red-500 @enderror"
                       placeholder="Enter email address">

                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Phone Number
                </label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none @error('phone') border-red-500 @enderror"
                       placeholder="Enter phone number">

                @error('phone')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col justify-end gap-3 pt-4 md:flex-row">
                <a href="{{ route('customers.index') }}"
                   class="px-5 py-2 text-center text-gray-600 transition border border-gray-300 rounded-lg hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2 text-white transition rounded-lg shadow bg-primary hover:opacity-90">
                    Save Customer
                </button>
            </div>

        </form>
    </div>

</div>
@endsection 