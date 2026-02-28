<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {

        $stats = [
            'total_sent' => EmailLog::where('status', 'sent')->count(),
            'customers' => Customer::count(),
            'email_templates' => EmailTemplate::count(),
            'total_sent' => EmailLog::count(),
            'today_sent' => EmailLog::where('status', 'sent')
                ->whereDate('sent_at', today())
                ->count(),
            'unique_customers' => EmailLog::distinct('customer_id')->count('customer_id'),
            'popular_templates' => EmailLog::select('email_template_id', DB::raw('count(*) as total'))
                ->with('template')
                ->groupBy('email_template_id')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
        ];

        return view('user.dashboard', compact('stats'));
    }
}
