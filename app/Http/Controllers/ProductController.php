<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(){
        $products =DB::table('product',)->get();
        return view('product.index',['products'=>$products]);
    }

    public function create(){
        return view('product.create');
    }
    public function store(Request $request)
    {
        $id = $request->id;
        $product_id = $request->product_id;
        $product_name =$request->product_name;
        $description =$request->p_description;
        $price = $request->price;
        $stock =$request->stock;
        $imagePath =$request->null;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('product', 'public');
        }


        DB::table('product')->insert([
            'id' => $id,
            'product_id' => $product_id,
            'name' => $product_name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
            'image' => $imagePath,

        ]);
        return redirect(route('product.index'));

    }


    public function edit($id){
        $product = DB::table('product')->where('id', $id)->first();

        return view('product.edit',['product'=>$product]);
    }
    public function update(Request $request, $id){
        $product = DB::table('product')->where('id', $id)->first();
        $id = $product->id;
        $product_id = $request->product_id;
        $product_name =$request->product_name;
        $description =$request->p_description;
        $price = $request->price;
        $stock =$request->stock;


        $old = DB::table('product')->where('id', $id)->first();
        $imagePath = $old->image;
        if($request->hasFile('image')){
            //delete Old image if exist
            Storage::disk('public')->delete($imagePath);
            //store new image
            $imagePath = $request->file('image')->store('product', 'public');
        }

        DB::table('product')->where('id', $id)->update([
            'id' => $id,
            'product_id' => $product_id,
            'name' => $product_name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
            'image' => $imagePath,
            'updated_at' => now()


        ]);
        return redirect(route('product.index'));


    }

    public function destroy($id){

        $old = DB::table('product')->where('id', $id)->first();
        $imagePath = $old->image;
        if($imagePath && Storage::disk('public')->exists($imagePath)){
            Storage::disk('public')->delete($imagePath);

        }
        DB::table('product')->where('id', $id)->delete();
        return redirect(route('product.index'));

    }




}
