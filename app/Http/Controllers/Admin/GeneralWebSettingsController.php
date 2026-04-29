<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\FeatureActivation;
use App\Models\GeneralWebSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GeneralWebSettingsController extends Controller
{


    public function index()
    {
        $webinfo = GeneralWebSettings::all();
        // $webConfig = $webinfo->pluck('value', 'name', 'status')->toArray();
        $webConfig = $webinfo->keyBy('name')->map(function ($item) {
            return [
                'value' => $item->value,
                'status' => $item->status,
            ];
        })->toArray();
        $features = FeatureActivation::all();
        $featuresConfig = $features->pluck('status', 'name')->toArray();
        return view('adminDash.settings.general', compact('webConfig','featuresConfig'));
    }


    public function headerLogo(Request $request){
        $manager = new ImageManager(new Driver());
        $request->validate([
            'header_logo_image'=> 'required|image'
        ]);
        if ($request->hasFile('image')) {
            $newname = Str::random(5) . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $manager->read($request->file('image'));
            $image->toPng()->save(base_path('public/adminDash/uploads/slider&banner/' . $newname));
        }
        GeneralWebSettings::where('name', 'web_logo')->update([
            'value' => $request->header_logo_image,
        ]);
        return back()->with('success','Logo update successfull');
}


    public function maintainance_mode(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'status' => 'required|in:0,1',
        ]);
        $maintainance = $request->name;
        $newStatus = $request->status;
        $value = $newStatus == 1 ? 'Activated' : 'Deactivated';

        $webinfo = GeneralWebSettings::where('name', $maintainance)->first();


        if (!$webinfo) {
            return response()->json(['message' => 'Record not found.'], 404);
        }

        $webinfo->status = $newStatus;
        $webinfo->value = $value;
        $webinfo->save();

        $action = $newStatus == 1 ? 'Activated' : 'Deactivated';
        return response()->json([
            'success' => true,
            // 'status' => $webinfo->maintainance,
            'message' => "Maintenance has been {$action} successfully!",
        ]);
    }




    public function smtp(Request $request)
    {
        //
    }
    public function gtag(Request $request)
    {
        $webDetailsToUpdate = [
            'web_name'        => $request->webName,
            'web_description' => $request->webDescription,
            'web_tags'        => $request->webTags,
        ];


        foreach ($webDetailsToUpdate as $name => $value) {

            if (!empty(trim($value))) {

                GeneralWebSettings::where('name', $name)->update([
                    'value' => $value,
                ]);
            }
        }
        return back()->with('success', 'Website Details Updated Successfull !');
    }



    public function webDetails(Request $request)
    {

        $webDetailsToUpdate = [
            'web_name'        => $request->webName,
            'web_description' => $request->webDescription,
            'web_tags'        => $request->webTags,
        ];


        foreach ($webDetailsToUpdate as $name => $value) {

            if (!empty(trim($value))) {

                GeneralWebSettings::where('name', $name)->update([
                    'value' => $value,
                ]);
            }
        }
        return back()->with('success', 'Website Details Updated Successfull !');
    }

    public function webContact(Request $request)
    {
        $webContactToUpdate = [
            'contact_address'        => $request->contact_address,
            'contact_phone' => $request->contact_phone,
            'contact_email'        => $request->contact_email,
        ];


        foreach ($webContactToUpdate as $name => $value) {

            if (!empty(trim($value))) {

                GeneralWebSettings::where('name', $name)->update([
                    'value' => $value,
                ]);
            }
        }
        return back()->with('success', 'Website Contact Details Updated Successfull !');
    }

    public function webMeta(Request $request)
    {
        $webMetaToUpdate = [
            'meta_title'        => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keyword'        => $request->meta_keyword,
        ];


        foreach ($webMetaToUpdate as $name => $value) {

            if (!empty(trim($value))) {

                GeneralWebSettings::where('name', $name)->update([
                    'value' => $value,
                ]);
            }
        }
        return back()->with('success', 'Website Meta Details Updated Successfull !');
    }







    public function maintainance()
    {
        $webinfo = GeneralWebSettings::all();
        // $webConfig = $webinfo->pluck('value', 'name', 'status')->toArray();
        $webConfig = $webinfo->keyBy('name')->map(function ($item) {
            return [
                'value' => $item->value,
                'status' => $item->status,
            ];
        })->toArray();
        $maintainanceStatus = $webConfig['maintainance']['status'] == '0';
        if ($maintainanceStatus) {
            return redirect(url('/'));
        }
        return view('maintainance');
    }
}
