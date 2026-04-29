<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\FeatureActivation;
use App\Models\FraudCheck;
use App\Models\GeneralWebSettings;
use App\Models\Logs;
use App\Models\Orders;
use App\Models\Product;
use App\Models\Thana;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\SteadfastService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\DB;

class OrderManageController extends Controller
{


    public function filter(Request $request)
    {
        $query = Orders::query();

        // STATUS
        if ($request->status) {
            $query->where('delivery_status', $request->status);
        }

        // SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('id', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        // DATE RANGE
        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->from)->startOfDay(),
                Carbon::parse($request->to)->endOfDay()
            ]);
        }

        // DAYS FILTER
        if ($request->days) {
            match ($request->days) {
                'today' => $query->whereDate('created_at', today()),
                'yesterday' => $query->whereDate('created_at', today()->subDay()),
                '7days' => $query->where('created_at', '>=', now()->subDays(7)),
                '30days' => $query->where('created_at', '>=', now()->subDays(30)),
                'this_year' => $query->whereYear('created_at', now()->year),
                'last_year' => $query->whereYear('created_at', now()->subYear()->year),
                default => null
            };
        }

        $orders = $query->latest()->get();

        return view('AdminDash.orders.extends.order_rows', compact('orders'))->render();
    }

    public function updateStatus(Request $request)
    {
        $order = Orders::find($request->id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found!']);
        }

        $logs = new Logs();
        $logs->user_id = auth()->id();
        $logs->order_id = $request->id;
        $logs->action_type = 'status_update';
        $logs->details = 'Order status changed from ' . $order->delivery_status . ' to ' . $request->status;
        $logs->order_status = $request->status;
        $logs->save();


        $order->delivery_status = $request->status;
        $order->updated_by = auth()->id();
        $order->save();



        $badgeClass = ($order->delivery_status == 'cancel') ? 'bg-danger' : 'bg-info';
        $statusText = ucfirst($order->delivery_status);
        $view = view('adminDash.orders.extends.buttons', compact('order'))->render();

        return response()->json([
            'success' => true,
            'status' => $order->delivery_status,
            'status_text' => $statusText,
            'badge_class' => $badgeClass,
            'order_id' => $order->id,
            'new_dropdown' => $view
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        Orders::whereIn('id', $request->ids)
            ->update(['delivery_status' => $request->status]);

        return response()->json(['success' => true]);
    }



    public function statusCount()
    {
        return response()->json([
            'new'        => Orders::where('delivery_status', 'new')->count(),
            'pending'    => Orders::where('delivery_status', 'pending')->count(),
            'approved'   => Orders::where('delivery_status', 'approved')->count(),
            'packaging'  => Orders::where('delivery_status', 'packaging')->count(),
            'in_courier' => Orders::where('delivery_status', 'in_courier')->count(),
            'delivered'  => Orders::where('delivery_status', 'delivered')->count(),
            'canceled'   => Orders::where('delivery_status', 'canceled')->count(),
            'returned'   => Orders::where('delivery_status', 'returned')->count(),
        ]);
    }



















    public function index()
    {
        $countorders = Orders::latest()->get();
        return view('adminDash.orders.all', compact('countorders'));
    }
    public function new()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'new')->get();
        return view('adminDash.orders.new', compact('orders', 'countorders'));
    }
    public function pending()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'pending')->get();
        return view('adminDash.orders.pending', compact('orders', 'countorders'));
    }
    public function approved()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'approved')->get();
        return view('adminDash.orders.approved', compact('orders', 'countorders'));
    }
    public function packaging()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'packaging')->get();
        return view('adminDash.orders.packaging', compact('orders', 'countorders'));
    }
    public function incourier()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'in_courier')
            ->orWhere('delivery_status', 'unknown')
            ->orWhere('delivery_status', 'in_review')
            ->orWhere('delivery_status', 'hold')
            ->orWhere('delivery_status', 'unknown_approval_pending')
            ->orWhere('delivery_status', 'cancelled_approval_pending')
            ->orWhere('delivery_status', 'partial_delivered_approval_pending')
            ->orWhere('delivery_status', 'delivered_approval_pending')
            ->orWhere('delivery_status', 'pending')
            ->get();
        $orderForPopup = Orders::where('courier_updated_by', auth()->id())
            ->where('delivery_status', 'in_review')
            ->where('courier_popup_shown', false)
            ->latest()
            ->first();
        return view('adminDash.orders.incourier', compact('orders', 'countorders'));
    }
    public function delivered()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'delivered')
            ->orWhere('delivery_status', 'partial_delivered')->get();
        return view('adminDash.orders.delivered', compact('orders', 'countorders'));
    }
    public function canceled()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'cancelled')->get();
        return view('adminDash.orders.canceled', compact('orders', 'countorders'));
    }
    public function returned()
    {
        $countorders = Orders::all();
        $orders = Orders::where('delivery_status', 'returned')
            ->get();
        return view('adminDash.orders.returned', compact('orders', 'countorders'));
    }


    // public function getUpazilas($districtId)
    // {
    //     $upazilas  = Thana::where('district_id', $districtId)
    //         ->orWhere('status', '1')->get();
    //         // ->pluck('name', 'id');

    //     return response()->json($upazilas);
    // }


    public function searchProducts(Request $request)
    {
        $term = $request->term;

        // নাম অথবা কোড দিয়ে সার্চ করা
        $products = Product::where('title', 'LIKE', '%' . $term . '%')
            ->orWhere('code', 'LIKE', '%' . $term . '%') // sku বা code
            ->limit(10)
            ->get();

        return response()->json($products);
    }
    // আপনার অর্ডারের মডেল

    // ... OrderController এর ভেতরে একটি মেথড ...

    protected $steadfast;

    public function __construct(SteadfastService $steadfast)
    {
        $this->steadfast = $steadfast;
    }

    // AJAX: Mark Order as In Courier
    public function placeSteadfastOrder($id)
    {
        $order = Orders::find($id);
        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Order Not Found']);
        }

        $payload = [
            'invoice' => $order->order_id,
            'recipient_name' => $order->name,
            'recipient_phone' => $order->phone,
            'recipient_address' => $order->address,
            'cod_amount' => (float)$order->grand_total,
            'note' => $order->comments,
        ];

        $response = $this->steadfast->createOrder($payload);

        if (!isset($response['status']) || $response['status'] != 200) {
            return response()->json(['status' => 'error', 'message' => 'Courier API Failed', 'api_response' => $response]);
        }

        $order->consignment_id = $response['consignment']['consignment_id'];
        $order->tracking_code = $response['consignment']['tracking_code'];
        $order->delivery_status = 'in_courier';
        $order->courier_updated_by = auth()->id();
        $order->courier_popup_shown = 0;
        $order->save();

        return response()->json([
            'status' => 'success',
            'consignment_id' => $order->consignment_id
        ]);
    }

    // Mark popup seen
    public function popupSeen($id)
    {
        $order = Orders::find($id);
        if ($order) {
            $order->courier_popup_shown = 1;
            $order->save();
        }
        return response()->json(['status' => 'ok']);
    }

    // Cron: Update Status from Steadfast
    public function updateStatuses()
    {
        $orders = Orders::whereNotNull('consignment_id')->get();

        foreach ($orders as $order) {
            $res = $this->steadfast->checkStatusByInvoice($order->order_id);
            if (isset($res['delivery_status'])) {
                $order->delivery_status = $res['delivery_status'];
                $order->save();
            }
        }

        return "Status Updated";
    }


    public function checkNewOrders(Request $request)
    {

        $seenOrderIds = session('seen_order_ids', []);

        // ২. নতুন (এবং অদেখা) অর্ডারগুলো খুঁজে বের করা
        $newOrders = Orders::where('created_at', '>', Carbon::now()->subHour(1)) // গত ১ ঘণ্টার মধ্যে তৈরি হয়েছে
            ->where('delivery_status', 'new') // শুধু পেন্ডিং অর্ডার দেখাবে
            ->whereNotIn('id', $seenOrderIds) // যা সেশনে দেখা হয়েছে তা বাদ দেওয়া
            ->get();

        $newOrderCount = $newOrders->count();

        // ৩. যদি নতুন অর্ডার পাওয়া যায়, তাহলে সেগুলোর ID সেশনে যুক্ত করা
        if ($newOrderCount > 0) {
            $newOrderIds = $newOrders->pluck('id')->toArray();

            // নতুন ID গুলো বিদ্যমান ID গুলোর সাথে যুক্ত করা
            $updatedSeenIds = array_unique(array_merge($seenOrderIds, $newOrderIds));

            // সেশন আপডেট করা
            session(['seen_order_ids' => $updatedSeenIds]);
        }

        // ৪. নতুন অর্ডারের সংখ্যা JSON ফরম্যাটে পাঠানো
        return response()->json([
            'new_count' => $newOrderCount
        ]);
    }








    public function create()
    {
        $districts = District::where('status', '1')->get();
        $thanas = Thana::where('status', '1')->get();
        return view('adminDash.orders.create', compact('districts', 'thanas'));
    }

    public function edit($id)
    {
        $districts = District::where('status', '1')->get();
        $thanas = Thana::where('status', '1')->get();
        $order = Orders::with('orderDetails.orderProduct.firstImage')->findOrFail($id);

        return view('adminDash.orders.edit', compact('order', 'districts', 'thanas'));
    }



    public function getCourierHistory(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:11'
        ]);

        $webConfig = GeneralWebSettings::first()->pluck('value', 'name', 'status')->toArray();
        $apiKey = $webConfig['fraud_check_api_key'];


        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
        ])->post(config('courierCheck.endpoint'), [
            'phone' => $request->phone
        ]);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch courier history'
            ], 400);
        }

        $data = $response->json()['courierData'] ?? null;

        if (!$data || !isset($data['summary'])) {
            return response()->json([
                'success' => false,
                'message' => 'No courier data found'
            ]);
        }

        return response()->json([
            'success' => true,
            'summary' => $data['summary'],
            'details' => collect($data)->except('summary')->values()
        ]);
    }

    public function show($id)
    {

        $order = Orders::where('id', $id)->get()->first();
        $orderLogs = Logs::with('user')->where('order_id', $id)->latest()->get();
        $phone = $order->phone;
        $features = FeatureActivation::all();
        $featuresConfig = $features->pluck('status', 'name')->toArray();

        if ($featuresConfig['fraud_check_api'] == '1') {
            $fraudCheck = FraudCheck::first();
            $apiKey = $fraudCheck->api_key;
            $endpoint = $fraudCheck->base_url;

            if (!$apiKey) {
                return response()->json(['error' => 'API Key is missing in configuration.'], 500);
            }
        }
        try {

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])
                ->timeout(15)
                ->post($endpoint, [
                    'phone' => $phone,
                ]);

            // ৩. API রেসপন্স হ্যান্ডেল
            if ($response->failed()) {
                // API 4xx বা 5xx ত্রুটি দিলে
                $response = 'API failed to return status.';
            }

            // ৪. সফল রেসপন্স ফেরত

        } catch (\Exception $e) {
            $response = 'Internal server error while fetching status.';
        }

        return view('adminDash.orders.show', compact('order', 'response', 'orderLogs'));
    }


    public function invoice($id)
    {
        $order = Orders::where('id', $id)->get()->first();
        return view('adminDash.orders.invoice', compact('order'));
    }
    public function update(Request $request)
    {
        //
    }


    public function destroy(Request $request)
    {
        //
    }

    /**
     * BDCourier API থেকে ফোন নম্বর ব্যবহার করে লাইভ স্ট্যাটাস নিয়ে আসে।
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function orderSearch(Request $request)
    {
        $output = '';

        // Ajax থেকে আসা 'search' প্যারামিটার দিয়ে অনুসন্ধান
        $searchTerm = $request->search;

        // কোয়েরি: id অথবা phone দিয়ে সার্চ করবে
        $orders = Orders::where('id', 'Like', '%' . $searchTerm . '%')
            ->orWhere('phone', 'Like', '%' . $searchTerm . '%')
            ->get();

        // যদি কোনো অর্ডার না পাওয়া যায়
        if ($orders->isEmpty()) {
            $output .= '<tr><td colspan="8" class="text-center text-danger">No Order found.</td></tr>';
            return response($output);
        }

        // ফলাফলগুলো HTML আকারে তৈরি করা
        foreach ($orders as $order) {
            // **সংশোধন ১:** delivery_status কন্ডিশন (ternary operator) ব্র্যাকেট দিয়ে ঠিক করা হলো
            $statusDisplay = ($order->delivery_status == 'new')
                ? '<span class="text-danger">New Order</span>'
                : '<span class="text-success">' . ucfirst($order->delivery_status) . '</span>';

            $output .=
                '<tr>
            <td scope="row">' . '<input type="checkbox" class="order-check">' . '</td>
            <td class="text-dark font-weight-bold">' . $order->name . '<br>' .
                $order->phone . '<br>' .
                $order->address . '<br>
            </td>
            <td class="text-dark font-weight-bold">
                <img style="height: 100px; width: 100px" src="' . asset('favicon.png') . '" alt=""><br>' .
                'Drop Shouder T-Shirt' . '<br>' .
                'Size : XL ' . ' Colour :' . ' White' .
                '</td>
            <td class="text-dark font-weight-bold">LM-' . $order->id . '</td>
            <td class="text-dark font-weight-bold">
                Total: ' . $order->total_amount . ' BDT <br>
                Paid: ' . $order->paid_amount . ' BDT <br>
                Due: ' . $order->grand_total . ' BDT <br>
            </td>
            <td class="text-dark font-weight-bold">
                Status: ' . $statusDisplay . '<br>
                Created at: ' . $order->created_at . '<br>
                Created by: ' . $order->created_by . '<br>
            </td>
            <td class="text-dark font-weight-bold">' . $order->comments . '</td>
            <td class="text-dark font-weight-bold">
                <a href="' . route('admin.order-show', $order->id) . '"><i class="fa-solid fa-eye"></i></a>
                <a href="' . route('admin.order-edit', $order->id) . '"><i class="fa-solid fa-pen-to-square"></i></a>
                <a href="' . route('admin.order-destroy', $order->id) . '"><i class="fa-solid fa-trash"></i></a>
            </td>
        </tr>';
        }
        return response($output);
    }



    public function live()
    {
        $countorders = Orders::all();
        return view('adminDash.orders.live', compact('countorders'));
    }

    public function filterByStatus(Request $request)
    {
        $status = $request->input('delivery_status');

        // 1. Filter the orders
        $orders = Orders::query();

        if ($status && $status !== 'all') {
            $orders->where('delivery_status', $status);
        }

        $filteredOrders = $orders->get();

        // 2. Render the Blade partial for the table rows
        // It's best practice to move the table row loop into a dedicated partial view
        $html = view('adminDash.orders.extends.order_rows', ['countorders' => $filteredOrders])->render();

        // 3. Return the response
        return response()->json([
            'html' => $html
        ]);
    }
}
