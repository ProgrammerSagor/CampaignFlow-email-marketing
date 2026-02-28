@extends('layouts.main')

@section('title', 'Dashboard')
@section('styles')

@endsection


@section('content')
    <div class="container p-4 mx-auto">


        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">


            <div class="relative p-6 overflow-hidden text-center text-white bg-green-600 shadow-xl rounded-2xl">
                <div class="absolute top-0 right-0 w-24 h-24 -mt-6 -mr-6 bg-white rounded-full opacity-10"></div>

                <div class="font-semibold opacity-80">
                    Total Customers
                </div>
                <div class="mt-2 text-4xl font-bold">
                    {{ $stats['customers'] }}
                </div>
            </div>

            <div class="relative p-6 overflow-hidden text-center text-white bg-yellow-600 shadow-xl rounded-2xl">
                <div class="absolute top-0 right-0 w-24 h-24 -mt-6 -mr-6 bg-white rounded-full opacity-10"></div>

                <div class="font-semibold opacity-80">
                    Total Email Templates
                </div>
                <div class="mt-2 text-4xl font-bold">
                    {{ $stats['email_templates'] }}
                </div>
            </div>

            <div class="relative p-6 overflow-hidden text-center text-white shadow-xl bg-slate-600 rounded-2xl">
                <div class="absolute top-0 right-0 w-24 h-24 -mt-6 -mr-6 bg-white rounded-full opacity-10"></div>

                <div class="font-semibold opacity-80">
                    Total Sent Emails
                </div>
                <div class="mt-2 text-4xl font-bold">
                    {{ $stats['total_sent'] }}
                </div>
            </div>

        </div>



        {{-- <div class="p-6 bg-white rounded shadow">
            <h2 class="mb-4 text-lg font-semibold">Popular Templates</h2>
            <div class="space-y-4">
                @forelse($stats['popular_templates'] as $item)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>{{ $item->template->name }}</span>
                            <span class="font-medium">{{ $item->total }} times</span>
                        </div>

                        <div class="w-full h-2 bg-gray-200 rounded-full">
                            @php
                                $maxTotal = $stats['popular_templates']->max('total');
                                $percentage = $maxTotal > 0 ? ($item->total / $maxTotal) * 100 : 0;
                            @endphp
                            <div class="h-2 bg-blue-600 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No Data Available</p>
                @endforelse
            </div>
        </div> --}}


        <div class="p-8 bg-white border border-gray-100 shadow-xl rounded-2xl">

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-700">
                    📊 Popular Templates
                </h2>
                <span class="px-3 py-1 text-xs font-medium text-indigo-600 bg-indigo-100 rounded-full">
                    Top Used
                </span>
            </div>

            <div class="space-y-6">
                @forelse($stats['popular_templates'] as $item)
                    @php
                        $maxTotal = $stats['popular_templates']->max('total');
                        $percentage = $maxTotal > 0 ? ($item->total / $maxTotal) * 100 : 0;
                    @endphp

                    <div class="p-4 transition-all duration-300 rounded-xl hover:bg-gray-50 group">

                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
                                <span class="font-medium text-gray-700 transition group-hover:text-indigo-600">
                                    {{ $item->template->name }}
                                </span>
                            </div>

                            <span class="px-3 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-full">
                                {{ $item->total }} times
                            </span>
                        </div>

                        <div class="w-full h-3 overflow-hidden bg-gray-200 rounded-full">
                            <div class="h-3 transition-all duration-700 ease-out rounded-full bg-gradient-to-r from-blue-500 to-indigo-600"
                                style="width: {{ $percentage }}%; background: linear-gradient(to right, #3b82f6, #4f46e5);">
                            </div>
                        </div>

                        <div class="mt-1 text-xs text-right text-gray-400">
                            {{ round($percentage, 1) }}%
                        </div>

                    </div>

                @empty
                    <div class="py-10 text-center text-gray-400">
                        <div class="mb-2 text-4xl">📭</div>
                        No Template Usage Data Found
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection


@section('scripts')


@endsection
