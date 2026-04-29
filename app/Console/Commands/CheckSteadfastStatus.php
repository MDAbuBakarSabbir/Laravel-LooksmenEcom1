<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Orders;
use App\Services\SteadfastService;

class CheckSteadfastStatus extends Command
{
    protected $signature = 'steadfast:check-status';
    protected $description = 'Check and update Steadfast parcel status';
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    /**
     * The console command description.
     *
     * @var string
     */

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = new SteadfastService();

        $orders = Orders::whereNotNull('tracking_code')
                               ->whereNotIn('delivery_status', ['delivered', 'cancelled'])
                               ->get();

        $statuses = [
            'delivered' => 'delivered',
            'cancelled' => 'cancelled',
            'in_review' => 'processing', // আপনার সিস্টেমের স্ট্যাটাসের সাথে ম্যাপ করুন
            // ... অন্যান্য Steadfast স্ট্যাটাস
        ];
        foreach ($orders as $order) {
            $response = $service->checkStatusByTrackingCode($order->tracking_code);

            if (isset($response['delivery_status'])) {
                $order->update(['courier_status' => $response['delivery_status']]);
                $this->info("Updated Order #{$order->id} to {$response['delivery_status']}");
            }
        }
    }
//     public function handle()
// {
//     $this->info("🚀 Checking Steadfast parcel status...");

//     $orders = Orders::where('delivery_status', 'in_courier')
//         ->whereNotNull('tracking_code')
//         ->get();

//     if ($orders->isEmpty()) {
//         $this->warn("⚠️ No orders found with 'in_courier' status and tracking_code.");
//         return;
//     }

//     $steadfast = new SteadfastService();

//     foreach ($orders as $order) {
//         $this->info("🔎 Checking Order ID: {$order->order_id}, Tracking: {$order->tracking_code}");

//         $status = $steadfast->checkStatusByTracking($order->tracking_code);

//         if ($status) {
//             $this->info("✅ Status received: {$status}");
//             $order->update(['delivery_status' => $status]);
//         } else {
//             $this->error("❌ Failed to get status for: {$order->tracking_code}");
//         }
//     }

//     $this->info("✅ Done checking all parcels!");
// }

}
