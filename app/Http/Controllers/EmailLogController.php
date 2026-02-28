<?php

namespace App\Http\Controllers;

use App\Jobs\SendBulkEmails;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmailLogController extends Controller
{
    public function index(Request $request)
    {
        $query = EmailLog::with(['customer', 'template'])
            ->latest();

        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

       
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

       
        if ($request->filled('template_id')) {
            $query->where('email_template_id', $request->template_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(20);

        
        $customers = Customer::orderBy('name')->get(['id', 'name', 'email']);
        $templates = EmailTemplate::orderBy('name')->get(['id', 'name']);

        return view('email-logs.index', compact('logs', 'customers', 'templates'));
    }

   
    public function show(EmailLog $emailLog)
    {
        $emailLog->load(['customer', 'template']);
        return view('email-logs.show', compact('emailLog'));
    }

  
    

   

    
    public function retry(EmailLog $emailLog)
    {
        if ($emailLog->status === 'failed') {
            $emailLog->update(['status' => 'pending']);

            SendBulkEmails::dispatch([$emailLog->customer_id], $emailLog->template);

            return redirect()->back()->with('success', 'Email queued for resending');
        }

        return redirect()->back()->with('error', 'Only failed emails can be resent.');
    }
}
