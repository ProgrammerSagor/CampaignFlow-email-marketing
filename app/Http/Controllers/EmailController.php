<?php

namespace App\Http\Controllers;

use App\Jobs\SendBulkEmails;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    // public function create()
    // {
    //     $templates = EmailTemplate::all();
    //     return view('user.customers.index', compact('templates'));
    // }

    public function send(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:email_templates,id',
            'customer_ids' => 'required|array',
            'customer_ids.*' => 'exists:customers,id',
        ]);

        $template = EmailTemplate::find($request->template_id);
        $customerIds = $request->customer_ids;

        // Chunk করে Job dispatch করুন (যেমন ১০০০ করে)
        foreach (array_chunk($customerIds, 1000) as $chunk) {
            SendBulkEmails::dispatch($chunk, $template);
        }

        return redirect()->back()->with('success', 'Emails have been queued for sending.');
    }
}
