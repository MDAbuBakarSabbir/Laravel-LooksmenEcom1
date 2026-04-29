<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Thana;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function address(Request $request){

        $districts = District::paginate(15, ['*'], 'district_page');

    // Thana Pagination
    $thanas = Thana::with('district')
                ->paginate(15, ['*'], 'thana_page');

    // If AJAX request for District only
    if ($request->ajax() && $request->ajax_type == 'district') {
        return view('admin.page.partials.district-table', compact('districts'))->render();
    }

    // If AJAX request for Thana only
    if ($request->ajax() && $request->ajax_type == 'thana') {
        return view('admin.page.partials.thana-table', compact('thanas'))->render();
    }


        // $districts = District::with('thanas')->paginate(15);
        // $thanas = Thana::with('district')->paginate(15);
        return view('adminDash.settings.address',compact('districts','thanas'));
    }



    public function districtstore(Request $request){

    }
    public function districtstatus(Request $request){
        $district = District::find($request->id);

        if (!$district) {
            return response()->json(['success' => false]);
        }

        // Only allow 0 and 1
        $district->status = $request->status == 1 ? 1 : 0;
        $district->save();

        return response()->json([
            'success' => true,
            'status' => $district->status
        ]);
    }
    public function thanastore(Request $request){
        //
    }
    public function thanastatus(Request $request){
        $thana = Thana::find($request->id);

        if (!$thana) {
            return response()->json(['success' => false]);
        }

        // Only allow 0 and 1
        $thana->status = $request->status == 1 ? 1 : 0;
        $thana->save();

        return response()->json([
            'success' => true,
            'status' => $thana->status
        ]);
    }


}
