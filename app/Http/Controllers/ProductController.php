<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->get('search');
        $perPage = $request->get('per_page', 10);

        $products = Product::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString(); // 🔥 keep search & per_page in pagination links

        return view('admin.products.index', compact('products', 'search', 'perPage'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
        {

            //dd('STORE HIT');
            $request->validate([
                'name'           => 'required',
                'price'          => 'required|numeric',
                'sale_price' => 'nullable|numeric|gte:price',
                'stock_total'    => 'required|integer',
                'profile_image'  => 'required|image',
                'gallery_images.*' => 'image',
                'product_video'  => 'nullable|mimes:mp4,webm',
                'status'         => 'required|boolean',
            ]);

            // 🔹 Profile image
            $profileName = uniqid('profile_').'.'.$request->profile_image->extension();
            $request->profile_image->move(
                public_path('uploads/products/profile'),
                $profileName
            );

            $product = Product::create([
                'name'            => $request->name,
                'slug'            => Str::slug($request->name),
                'description'     => $request->description,
                'price'           => $request->price,
                'sale_price'      => $request->sale_price,
                'stock_total'     => $request->stock_total,
                'stock_available' => $request->stock_total,
                'stock_sold'      => 0,
                'sku'             => $request->sku,
                'image'           => $profileName,
                'status'          => $request->status,
            ]);

            // 🔹 Gallery images
            if ($request->hasFile('gallery_images')) {
                foreach ($request->gallery_images as $image) {
                    $name = uniqid('gallery_').'.'.$image->extension();
                    $image->move(public_path('uploads/products/gallery'), $name);

                    ProductMedia::create([
                        'product_id' => $product->id,
                        'type' => 'image',
                        'file' => $name,
                    ]);
                }
            }

            // 🔹 Video
            if ($request->hasFile('product_video')) {
                $videoName = uniqid('video_').'.'.$request->product_video->extension();
                $request->product_video->move(
                    public_path('uploads/products/video'),
                    $videoName
                );

                ProductMedia::create([
                    'product_id' => $product->id,
                    'type' => 'video',
                    'file' => $videoName,
                ]);
            }

            return redirect()->route('products.index')
                ->with('success', 'Product added successfully');
        }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
{
    $request->validate([
        'name'        => 'required',
        'price'       => 'required|numeric',
        'sale_price'  => 'nullable|numeric|min:0',
        'stock_total' => 'required|integer',
        'status'      => 'required|boolean',
        'profile_image' => 'nullable|image',
        'gallery_images.*' => 'image',
        'product_video' => 'nullable|mimes:mp4,webm',
    ]);

    /* 🔹 Profile image replace */
    if ($request->hasFile('profile_image')) {

        if ($product->image && file_exists(public_path('uploads/products/profile/'.$product->image))) {
            unlink(public_path('uploads/products/profile/'.$product->image));
        }

        $name = uniqid('profile_').'.'.$request->profile_image->extension();
        $request->profile_image->move(
            public_path('uploads/products/profile'),
            $name
        );

        $product->image = $name;
    }

    /* 🔹 Delete selected gallery images */
    if ($request->has('delete_media')) {

        $medias = ProductMedia::whereIn('id', $request->delete_media)->get();

        foreach ($medias as $media) {
            $path = public_path('uploads/products/gallery/'.$media->file);

            if (file_exists($path)) {
                unlink($path);
            }

            $media->delete();
        }
    }

    /* 🔹 Add new gallery images */
    if ($request->hasFile('gallery_images')) {
        foreach ($request->gallery_images as $image) {
            $name = uniqid('gallery_').'.'.$image->extension();
            $image->move(public_path('uploads/products/gallery'), $name);

            ProductMedia::create([
                'product_id' => $product->id,
                'type' => 'image',
                'file' => $name,
            ]);
        }
    }

    /* 🔹 Video delete */
    if ($request->has('delete_video')) {

        $video = $product->media()->where('type','video')->first();

        if ($video) {
            $path = public_path('uploads/products/video/'.$video->file);

            if (file_exists($path)) {
                unlink($path);
            }

            $video->delete();
        }
    }

    /* 🔹 Video replace/add */
    if ($request->hasFile('product_video')) {

        // delete old video
        $old = $product->media()->where('type','video')->first();
        if ($old) {
            $path = public_path('uploads/products/video/'.$old->file);
            if (file_exists($path)) unlink($path);
            $old->delete();
        }

        $videoName = uniqid('video_').'.'.$request->product_video->extension();
        $request->product_video->move(
            public_path('uploads/products/video'),
            $videoName
        );

        ProductMedia::create([
            'product_id' => $product->id,
            'type' => 'video',
            'file' => $videoName,
        ]);
    }

    /* 🔹 Product fields update */
    $product->update([
        'name'            => $request->name,
        'slug'            => Str::slug($request->name),
        'description'     => $request->description,
        'price'           => $request->price,
        'sale_price'      => $request->sale_price,
        'stock_total'     => $request->stock_total,
        'stock_available' => $request->stock_total - $product->stock_sold,
        'sku'             => $request->sku,
        'status'          => $request->status,
    ]);

    return redirect()->route('products.index')
        ->with('success', 'Product updated successfully');
}

    public function destroy(Product $product)
    {
        // 🔥 Delete profile image
        if ($product->image && file_exists(public_path('uploads/products/profile/'.$product->image))) {
            unlink(public_path('uploads/products/profile/'.$product->image));
        }

        // 🔥 Delete gallery + video
        foreach ($product->media as $media) {
            $path = $media->type === 'image'
                ? 'uploads/products/gallery/'
                : 'uploads/products/video/';

            if (file_exists(public_path($path.$media->file))) {
                unlink(public_path($path.$media->file));
            }
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully');
    }

    public function show(Product $product)
    {
        $product->load('media');
        return response()->json($product);
    }
}
