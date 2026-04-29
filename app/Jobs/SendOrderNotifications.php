<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendOrderNotifications implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->order->user && $this->order->user->email) {
        Mail::to($this->order->user->email)->send(new OrderInvoiceMail($this->order));
    }

    // ২. হোয়াটসঅ্যাপ পাঠানো
    $this->sendWhatsAppInvoice($this->order);
    }
}
