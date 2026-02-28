<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BulkEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $template;
    public $customer;
    public $emailLog;
    
    public function __construct($template, $customer, $emailLog = null)
    {
        $this->template = $template;
        $this->customer = $customer;
        $this->emailLog = $emailLog;
    }

  

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->template->subject,
        );
    }



   
    public function content(): Content
    {
        return new Content(
            view: 'emails.bulk',
            with: [
                'body' => $this->template->body,
                'customer' => $this->customer,
            ],
        );
    }

    public function sent($mailer)
    {
        if ($this->emailLog) {
            $this->emailLog->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }
    }

   
    public function failed(\Exception $e)
    {
        if ($this->emailLog) {
            $this->emailLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }

        Log::error('ইমেইল পাঠাতে ব্যর্থ: ' . $e->getMessage(), [
            'customer_id' => $this->customer->id,
            'template_id' => $this->template->id,
        ]);
    }






    // /**
    //  * Get the attachments for the message.
    //  *
    //  * @return array<int, \Illuminate\Mail\Mailables\Attachment>
    //  */
    // public function attachments(): array
    // {
    //     if ($this->template->thumbnail) {
    //         return [
    //             \Illuminate\Mail\Mailables\Attachment::fromPath(
    //                 storage_path('app/public/' . $this->template->thumbnail)
    //             )
    //         ];
    //     }
    //     return [];
    // }
}
