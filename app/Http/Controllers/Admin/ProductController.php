<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use App\Models\Product;
use App\Models\Attribute;
use App\Models\AttributeValues;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Color;
use App\Models\ProductAttributes;
use App\Models\ProductColors;
use App\Models\ProductImage;
use App\Models\SubCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        $products = Product::latest()->get();
        $attributes = Attribute::all();
        return view('adminDash.products.index', compact('categories', 'products', 'attributes'));
    }
    public function bulk()
    {
        return view('adminDash.products.bulk_create');
    }


    public function image(Request $request)
    {
        return $request;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', '1')->get();
        $colors = Color::where('status', '1')->get();
        $attributes = Attribute::where('status', '1')->get();


        return view('adminDash.products.create', compact('categories', 'colors', 'attributes'));
    }


    public function getSubcategories($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)
            ->where('status', '1')
            ->pluck('name', 'id');

        return response()->json($subcategories);
    }

    public function getChildCategory($subcategory_id)
    {
        $childcategories = ChildCategory::where('subcategory_id', $subcategory_id)
            ->where('status', '1')
            ->pluck('name', 'id');

        return response()->json($childcategories);
    }


    public function getAttributeValues($attribute_id)
    {
        $attributeValues = AttributeValues::where('attribute_id', $attribute_id)
            ->where('status', '1')
            ->pluck('value', 'id');

        return response()->json($attributeValues);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title'            => 'required',
            'category_id'      => 'required',
            'subcategory_id'   => 'required',
            'childcategory_id' => 'required',
            'description'      => 'required',
            'old_price'        => 'required',
            'new_price'        => 'required',
            'stock'            => 'required',
            'images.*'         => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $productcournt = Product::all()->count();
        if ($productcournt != 1) {
            $procount = 1;
        } else {
            $procount = $productcournt;
        }
        $currentYear = Carbon::now()->year;
        $product = Product::create([
            'title'             => $request->title,
            'slug'              => Str::slug($request->title),
            'category_id'       => $request->category_id,
            'subcategory_id'    => $request->subcategory_id ?? null,
            'childcategory_id'  => $request->childcategory_id ?? null,
            'brand_id'          => $request->brand_id ?? null,
            'old_price'         => $request->old_price,
            'new_price'         => $request->new_price,
            'stock'             => $request->stock,
            'code'              => $currentYear . $procount + 1,
            'description'       => $request->description,
            'video'             => $request->video ?? null,
            'cod'               => $request->cod ?? 1,
            'advance_amount'    => $request->advance_amount ?? null,
            'created_at'        => now(),
        ]);
        $product->save();

        // Store Images
        $manager = new ImageManager(new Driver());
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $proimage) {

                $imgName = $product->id . '-' . uniqid() . Str::random(7) . '.' . $proimage->getClientOriginalExtension();
                $image = $manager->read($proimage);
                $image->toPng()->save(base_path('public/adminDash/images/product/' . $imgName));
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $imgName,
                ]);
            }
        }


        // Attributes
        if ($request->attributeValue) {
            foreach ($request->attributeValue as $value) {
                ProductAttributes::create([
                    'product_id' => $product->id,
                    'attribute_id' => $request->attribute_id,
                    'attribute_value' => $value,
                    'created_at' => now(),
                ]);
            }
        }
        // Colors
        if ($request->color) {
            foreach ($request->color as $color) {
                ProductColors::create([
                    'product_id' => $product->id,
                    'color_id' => $color,
                    'created_at' => now(),
                ]);
            }
        }
        // return redirect(route('product.index'))->with('success', 'Product Added Successfully!');
        session()->flash('success', 'Product created successfully!');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function view(Product $Product, $id)
    {
        $product = Product::where('id', $id)->first();
        $proImages = ProductImage::where('product_id', $id)->get();
        return view('adminDash.products.info', compact('product', 'proImages'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Request $request, $id)
    {
        $product = Product::where('id', $id)->first();
        $categories = Category::where('status', '1')->get();
        $colors = Color::where('status', '1')->get();
        $attributes = Attribute::where('status', '1')->get();
        return view('adminDash.products.edit', compact('categories', 'colors', 'attributes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $Product)
    {
        //
    }



    public function copy(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'copies' => 'required|integer|min:1|max:20',
        ]);

        $original = Product::find($request->product_id);

        if (!$original) {
            return response()->json(['message' => 'Original product not found'], 404);
        }

        for ($i = 1; $i <= $request->copies; $i++) {

            // Total Product Count
            $total = Product::count() + 1;

            // New Product Code = Year.TotalProductCount
            $newCode = date("Y") . $total;

            // Duplicate Product
            $newProduct = $original->replicate();
            $newProduct->code = $newCode;
            $newProduct->created_at = now();
            $newProduct->save();
        }

        return response()->json([
            'message' => "Successfully copied {$request->copies} items!"
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $proImages = ProductImage::where('product_id', $id)->get();
        $proAttributes = ProductAttributes::where('product_id', $id)->get();
        $proColors = ProductColors::where('product_id', $id)->get();





        foreach ($proImages as $img) {
            if (file_exists(public_path('public/adminDash/images/product/' .$img->image))) {
                unlink(public_path('public/adminDash/images/product/' . $img->image));
            }
            $img->delete();
        }
        if ($proAttributes) {
            foreach ($proAttributes as $attr) {
                $attr->delete();
            }
        }
        if ($proColors) {
            foreach ($proColors as $color) {
                $color->delete();
            }
        }
        $product->delete();
        // $product->destroy();

        session()->flash('success', 'Product deleted successfully!');
        return redirect()->back();
    }



    public function todays_deal_status(Request $request)
    {
        $product = Product::find($request->id);

        if (!$product) {
            return response()->json(['success' => false]);
        }

        $product->todays_deal = $request->status == 1 ? 1 : 0;
        $product->save();

        return response()->json([
            'success' => true,
            'status' => $product->status,
        ]);
    }


    public function status(Request $request)
    {
        $product = Product::find($request->id);

        if (!$product) {
            return response()->json(['success' => false]);
        }

        $product->status = $request->status == 1 ? 1 : 0;
        $product->save();

        return response()->json([
            'success' => true,
            'status' => $product->status,
        ]);
    }
}
