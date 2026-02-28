@extends('layouts.main')

@section('title', 'Email Templates')

@section('content')
    <div class="container p-4 mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Email Log</h1>
           
        </div>

        
        <div class="p-4 mb-6 bg-white rounded shadow">
            <form method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-5">
                <div>
                    <label class="block mb-1 text-sm font-medium">Status</label>
                    <select name="status" class="w-full p-2 border rounded">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Customer</label>
                    <select name="customer_id" class="w-full p-2 border rounded">
                        <option value="">All Customers</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Template</label>
                    <select name="template_id" class="w-full p-2 border rounded">
                        <option value="">All Templates</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}"
                                {{ request('template_id') == $template->id ? 'selected' : '' }}>
                                {{ $template->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-medium">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full p-2 border rounded">
                </div>
                <div class="flex gap-2 md:col-span-5">
                    <button type="submit" class="px-4 py-2 text-white rounded bg-primary hover:opacity-90">
                        Filter
                    </button>
                    <a href="{{ route('email-logs.index') }}"
                        class="px-4 py-2 text-white bg-gray-500 rounded hover:bg-gray-600">
                        Reset
                    </a>
                </div>
            </form>
        </div>

       
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Customer
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Template
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Subject
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Sent At</th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Action
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($logs as $log)
                        <tr>
                            <td class="px-6 py-4">#{{ $log->id }}</td>
                            <td class="px-6 py-4">
                                {{ $log->customer->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $log->template->name }}
                            </td>
                            <td class="px-6 py-4">{{ $log->subject }}</td>
                            <td class="px-6 py-4">
                                @if ($log->status == 'sent')
                                    <span class="px-2 py-1 text-xs text-green-800 bg-green-100 rounded-full">Sent</span>
                                @elseif($log->status == 'pending')
                                    <span
                                        class="px-2 py-1 text-xs text-yellow-800 bg-yellow-100 rounded-full">Pending</span>
                                @else
                                    <span class="px-2 py-1 text-xs text-red-800 bg-red-100 rounded-full">Failed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $log->created_at ? $log->created_at->format('d M Y, h:i A') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('email-logs.show', $log) }}" class="mr-2 text-blue-600 hover:underline">
                                    Details
                                </a>
                                @if ($log->status == 'failed')
                                    <form action="{{ route('email-logs.retry', $log) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:underline"
                                            onclick="return confirm('Retry sending this email?')">
                                            Retry
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                No logs found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>
@endsection
