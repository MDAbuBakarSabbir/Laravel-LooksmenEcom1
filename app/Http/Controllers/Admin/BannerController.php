<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('adminDash.slider&banner.banner.index',compact('banners'));
    }
    public function create()
    {
        return view('adminDash.category.main.create');
    }
    public function store(Request $request)
    {
        $manager = new ImageManager(new Driver());
        $request->validate([
            'image' => 'required|image'
        ]);
        if ($request->hasFile('image')) {
            $newname = Str::random(5) . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $manager->read($request->file('image'));
            $image->toPng()->save(base_path('public/adminDash/uploads/slider&banner/' . $newname));
        }

        $banners = new Banner();
        $banners->image = $newname;
        $banners->url = $request->url;
        $banners->created_at = now();
        $banners->save();

        return response()->json([
            'success'=> true,
            'data'=>$banners,
            'message' => 'Banner Added successfully!'
        ]);
    }
    public function status(Request $request)
    {
        $banner = Banner::findOrFail($request->id);
        if (!$banner) {
            return response()->json(['success' => false]);
        }
        $banner->status = $request->status == 1 ? 1 : 0;
        $banner->save();

        return response()->json([
            'success' => true,
            'status' => $banner->status
        ]);
    }
    public function edit($id)
    {
        $banner = Banner::where('id',$id)->first();
        return view('adminDash.slider&banner.banner.edit',compact('banner'));
    }

    public function update()
    {

    }
    public function destroy()
    {

    }
}
