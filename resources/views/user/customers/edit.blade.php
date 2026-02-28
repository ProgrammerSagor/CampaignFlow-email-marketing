@extends('layouts.main')

@section('title', 'Edit Customer')

@section('content')
<div class="max-w-4xl p-4 mx-auto md:p-6">

    <div class="flex flex-col gap-3 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
                Edit Customer
            </h1>
            <p class="text-sm text-gray-500">
                Update customer information below.
            </p>
        </div>

        <a href="{{ route('customers.index') }}"
           class="px-4 py-2 text-sm text-center text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
            ← Back to List
        </a>
    </div>

    <div class="p-6 bg-white shadow-xl rounded-2xl">

        <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Customer Name *
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $customer->name) }}"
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
                <input type="email"
                       name="email"
                       value="{{ old('email', $customer->email) }}"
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
                <input type="text"
                       name="phone"
                       value="{{ old('phone', $customer->phone) }}"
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
                    Update Customer
                </button>
            </div>

        </form>
    </div>

</div>
@endsection