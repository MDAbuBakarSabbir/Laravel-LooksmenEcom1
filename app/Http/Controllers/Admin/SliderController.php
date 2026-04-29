<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use function Symfony\Component\Clock\now;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->get();
        return view('adminDash.slider&banner.slider.index', compact('sliders'));
    }
    public function create()
    {
        return view('adminDash.slider&banner.slider.create');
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


        $sliders = new Slider();
        $sliders->image = $newname;
        $sliders->url = $request->url;
        $sliders->created_at = now();
        $sliders->save();

        return response()->json([
            'success' => true,
            'data' => $sliders,
            'message' => 'Slider Added successfully!'
        ]);
        // return back()->with('success', 'Create successfull');
    }

    public function status(Request $request)
    {
        $slider = Slider::find($request->id);

        if (!$slider) {
            return response()->json(['success' => false]);
        }

        // Only allow 0 and 1
        $slider->status = $request->status == 1 ? 1 : 0;
        $slider->save();

        return response()->json([
            'success' => true,
            'status' => $slider->status
        ]);
    }

    public function update() {}
    public function destroy() {}
}
