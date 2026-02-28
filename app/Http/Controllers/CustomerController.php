<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{

    public function index()
    {


        $customers = Customer::latest()->get();
        $templates = EmailTemplate::all();
        return view('user.customers.index', compact('customers', 'templates'));
    }


    public function create()
    {
        return view('user.customers.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable',
            'email' => 'required|email|unique:customers',
            'phone' => 'nullable',
        ]);
        Customer::create($request->all());
        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }




    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('user.customers.edit', compact('customer'));
    }


    public function update(Request $request, Customer $customer)
    {

        $request->validate([
            'name' => 'nullable',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
        ]);

        $customer->update($request->all());
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }


 

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }


    // Import from JSON


    public function importForm()
    {
        return view('user.customers.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json',
        ]);

        $json = file_get_contents($request->file('json_file')->getRealPath());
        $data = json_decode($json, true);

        foreach ($data as $row) {
            Customer::updateOrCreate(
                ['email' => $row['email']],
                ['name' => $row['name'] ?? null, 'phone' => $row['phone'] ?? null]
            );
        }

        return redirect()->route('customers.index')->with('success', 'Customers imported successfully.');
    }


    public function export()
    {
        $customers = Customer::all(['name', 'email', 'phone']);
        $json = json_encode($customers, JSON_PRETTY_PRINT);
        $filename = 'customers_' . now()->format('Y_m_d_H_i_s') . '.json';
        Storage::disk('local')->put('exports/' . $filename, $json);
        return response()->download(storage_path('app/exports/' . $filename))->deleteFileAfterSend(true);
    }
}
