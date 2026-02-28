@extends('layouts.main')

@section('title', 'Profile Settings')

@section('content')
<div class="min-h-screen py-10 bg-gray-100">
    <div class="max-w-5xl mx-auto space-y-8">

        <div class="p-6 bg-white shadow rounded-2xl">
            <h2 class="text-2xl font-bold text-gray-800">Profile Settings</h2>
            <p class="mt-1 text-gray-500">Manage your account information and security.</p>
        </div>

        <div class="p-6 bg-white shadow rounded-2xl">
            <h3 class="mb-4 text-xl font-semibold text-gray-700">Profile Information</h3>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', auth()->user()->name) }}"
                               class="w-full px-4 py-2 mt-1 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', auth()->user()->email) }}"
                               class="w-full px-4 py-2 mt-1 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit"
                            class="px-6 py-2 text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <div class="p-6 bg-white shadow rounded-2xl">
            <h3 class="mb-4 text-xl font-semibold text-gray-700">Update Password</h3>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                    <div>
                        <label class="block text-sm font-medium text-gray-600">Current Password</label>
                        <input type="password" name="current_password"
                               class="w-full px-4 py-2 mt-1 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">New Password</label>
                        <input type="password" name="password"
                               class="w-full px-4 py-2 mt-1 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full px-4 py-2 mt-1 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>

                </div>

                <div class="mt-6">
                    <button type="submit"
                            class="px-6 py-2 text-white transition bg-green-600 rounded-lg hover:bg-green-700">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        <div class="p-6 bg-white border border-red-200 shadow rounded-2xl">
            <h3 class="mb-3 text-xl font-semibold text-red-600">Delete Account</h3>
            <p class="mb-4 text-gray-600">
                Once your account is deleted, all of its resources and data will be permanently deleted.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <button type="submit"
                        onclick="return confirm('Are you sure you want to delete your account?')"
                        class="px-6 py-2 text-white transition bg-red-600 rounded-lg hover:bg-red-700">
                    Delete Account
                </button>
            </form>
        </div>

    </div>
</div>
@endsection