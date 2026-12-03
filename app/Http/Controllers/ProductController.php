<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $products = Product::all();
       return view('backend.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('backend.products.create');
    }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request);
       $Product = new Product;
        $request->validate(
['name'=> 'required |max:50 | min:5',
'details'=> 'required|max:300 | min:5 ',
'price'=> 'required| gt:5 ',
'quantity'=> 'required| gt:5 ',
'featured_photo'=> 'image|mimes:jpeg,png,jpg|max:2048 ',
]);

$imageName = 'PR' . time() . '.' . $request->featured_photo->extension();
//upload photo
$request->file('featured_photo')->move(public_path('backend/featured_photo'),$imageName);

$Product->name = $request->name;
$Product->Description = $request->details;
$Product->price = $request->price;
$Product->Quantity = $request->quantity;
$Product->featured_photo = 'backend/featured_photo/' . $imageName;

// dd($Product);

$Product->save();
return redirect("/products")->with('success','new product addes successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
      // dd($product);
      $product->delete();
      return redirect("/products")->with('success','product delete successfully');
    }
}
