<?php

namespace App\Http\Controllers;

use App\Models\GeneralWebSettings;
use App\Models\IncompleteOrders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IncompleteOrdersController extends Controller
{
    public function index(){
        $incomOrders = IncompleteOrders::paginate(10);
        return view('AdminDash.orders.incomplete',compact('incomOrders'))->with('success','successfull');
    }

    public function checkFraud(Request $request)
    {
        $phone = $request->phone;
        $webConfig = GeneralWebSettings::first()->pluck('value', 'name', 'status')->toArray();
        $apiKey = $webConfig['fraud_check_api_key'];


        if ($webConfig['fraud_check_api_url'] == null) {
            $base_url = 'https://api.bdcourier.com/courier-check';
        } else {
            $base_url = $webConfig['fraud_check_api_url'];
        }
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->post(config('courierCheck.endpoint'), [
                'phone' => $phone
            ]);

            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }
}
