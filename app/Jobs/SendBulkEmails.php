<?php

namespace App\Jobs;

use App\Mail\BulkEmail;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBulkEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $customerIds;
    protected $template;

    public $timeout = 1200;
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(array $customerIds, EmailTemplate $template)
    {
        $this->customerIds = $customerIds;
        $this->template = $template;
    }

    /**
     * Execute the job.
     */
    // public function handle(): void
    // {
    //     $customers = Customer::whereIn('id', $this->customerIds)->get();
    //     foreach ($customers as $customer) {
    //         Mail::to($customer->email)->queue(new BulkEmail($this->template, $customer));
    //     }
    // }

    public function handle()
    {
        $customers = Customer::whereIn('id', $this->customerIds)->get();

        foreach ($customers as $customer) {
            try {
                
                $emailLog = EmailLog::create([
                    'customer_id' => $customer->id,
                    'email_template_id' => $this->template->id,
                    'recipient_email' => $customer->email,
                    'subject' => $this->template->subject,
                    'status' => 'sent',
                ]);

                
                Mail::to($customer->email)
                    ->queue(new BulkEmail($this->template, $customer, $emailLog));

                Log::info('Email has been queued', [
                    'customer_id' => $customer->id,
                    'email' => $customer->email,
                    'log_id' => $emailLog->id
                ]);
            } catch (\Exception $e) {
                
                Log::error('Email Log make failed : ' . $e->getMessage(), [
                    'customer_id' => $customer->id,
                    'template_id' => $this->template->id,
                ]);
            }
        }
    }


    public function failed(\Throwable $exception)
    {
        
        EmailLog::whereIn('customer_id', $this->customerIds)
            ->where('email_template_id', $this->template->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'failed',
                'error_message' => 'Job Failed: ' . $exception->getMessage()
            ]);

        Log::error('SendBulkEmails Job Failed', [
            'customer_ids' => $this->customerIds,
            'error' => $exception->getMessage()
        ]);
    }
}
