@extends('layouts.main')

@section('title', 'Customers')

@section('content')
    <div class="p-4 md:p-6">

        <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 md:text-3xl">
                    Customers List
                </h1>
                <p class="text-sm text-gray-500">
                    Total Customers: {{ $customers->count() }}
                </p>
            </div>

            <div>
                <a href="{{ route('customers.create') }}"
                    class="inline-block px-4 py-2 text-white transition rounded-lg shadow bg-primary hover:opacity-90">
                    + Add Customer
                </a>
            </div>
        </div>



        <form action="{{ route('emails.send') }}" method="POST" id="bulkEmailForm">
            @csrf
            <input type="hidden" name="template_id" id="template_id" value="">
            <div class="h-[70vh] overflow-y-auto border rounded-lg">
                <table class="h-screen min-w-full overflow-y-auto bg-white border">
                    <thead class="sticky top-0 z-10 bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border"><input type="checkbox" id="selectAll"></th>
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Email</th>
                            <th class="px-4 py-2 border">Phone</th>
                            <th class="px-4 py-2 border">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td class="px-4 py-2 border"><input type="checkbox" name="customer_ids[]"
                                        value="{{ $customer->id }}" class="customerCheckbox"></td>
                                <td class="px-4 py-2 border">{{ $customer->name }}</td>
                                <td class="px-4 py-2 border">{{ $customer->email }}</td>
                                <td class="px-4 py-2 text-center border">
                                    @if (!empty($customer->phone))
                                        {{ $customer->phone }}
                                    @else
                                        <span class="italic text-gray-500">N/A</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 border">
                                    <a href="{{ route('customers.edit', $customer) }}"
                                        class="text-blue-600 hover:underline">Edit</a>

                                    <a href="{{ route('customers.destroy', $customer->id) }}"
                                        onclick="return confirm('Are you sure?')" class="ml-2 text-red-600 hover:underline">
                                        Delete
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>



          

            <div class="mt-8">
                <label for="templateSelect" class="block font-medium">Select Template:</label>
                <select name="template_id" id="templateSelect" class="p-2 border rounded" required>
                    <option value="">-- Select Template --</option>
                    @foreach ($templates as $template)
                        <option value="{{ $template->id }}">{{ $template->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 ml-2 text-white rounded bg-primary">Send Email to Selected
                    Customers</button>
            </div>
        </form>
    </div>

    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('selectAll').addEventListener('change', function() {
            let checkboxes = document.querySelectorAll('.customerCheckbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    </script>
@endsection
