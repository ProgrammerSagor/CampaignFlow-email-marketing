@extends('layouts.main')

@section('title', 'Email Templates')





@section('content')
    <div class="container p-4 mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Email Log #{{ $emailLog->id }}</h1>
            <a href="{{ route('email-logs.index') }}" class="px-4 py-2 text-white bg-gray-500 rounded hover:bg-gray-600">
                Back
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="p-6 bg-white rounded shadow">
                <h2 class="mb-4 text-lg font-semibold">Basic Information</h2>
                <table class="w-full">
                    <tr class="border-b">
                        <td class="py-2 font-medium">Status</td>
                        <td class="py-2">
                            @if ($emailLog->status == 'sent')
                                <span class="px-2 py-1 text-xs text-green-800 bg-green-100 rounded-full">Sent</span>
                            @elseif($emailLog->status == 'pending')
                                <span class="px-2 py-1 text-xs text-yellow-800 bg-yellow-100 rounded-full">Pending</span>
                            @else
                                <span class="px-2 py-1 text-xs text-red-800 bg-red-100 rounded-full">Failed</span>
                            @endif
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Recipient Email</td>
                        <td class="py-2">{{ $emailLog->recipient_email }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Subject</td>
                        <td class="py-2">{{ $emailLog->subject }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Sent At</td>
                        <td class="py-2">
                            {{ $emailLog->created_at ? $emailLog->created_at->format('d M Y, h:i A') : '-' }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Created At</td>
                        <td class="py-2">
                            {{ $emailLog->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                </table>
            </div>

            <div class="p-6 bg-white rounded shadow">
                <h2 class="mb-4 text-lg font-semibold">Customer Information</h2>
                <table class="w-full">
                    <tr class="border-b">
                        <td class="py-2 font-medium">Name</td>
                        <td class="py-2">
                            {{ $emailLog->customer->name }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Email</td>
                        <td class="py-2">{{ $emailLog->customer->email }}</td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Phone</td>
                        <td class="py-2">{{ $emailLog->customer->phone ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>

            <div class="p-6 bg-white rounded shadow md:col-span-2">
                <h2 class="mb-4 text-lg font-semibold">Template Information</h2>
                <table class="w-full">
                    <tr class="border-b">
                        <td class="py-2 font-medium">Template Name</td>
                        <td class="py-2">
                            
                            {{ $emailLog->template->name }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="py-2 font-medium">Template Subject</td>
                        <td class="py-2">{{ $emailLog->template->subject }}</td>
                    </tr>
                </table>

                <div class="mt-4">
                    <h3 class="mb-2 font-medium">Template Content:</h3>
                    <div class="p-4 border rounded bg-gray-50">
                        {!! $emailLog->template->body !!}
                    </div>
                </div>
            </div>

            @if ($emailLog->error_message)
                <div class="p-6 bg-white rounded shadow md:col-span-2">
                    <h2 class="mb-2 text-lg font-semibold text-red-600">Error Message</h2>
                    <div class="p-4 border border-red-200 rounded bg-red-50">
                        {{ $emailLog->error_message }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
