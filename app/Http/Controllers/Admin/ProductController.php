<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    //create page
    public function createPage(){

        $categories = Category::select('id','name')->get();
        return view('admin.product.create',compact('categories'));
    }

    //create
    public function create(Request $request){
       $this->checkValidation($request,"create");

        //dd($request);

        $data = $this->getData($request);

        if($request->hasFile("image")){
            $fileName = uniqid() . $request->file("image")->getClientOriginalName();
            $request->file("image")-> move ( public_path() . "/productImage/" , $fileName);
            $data['image'] = $fileName;
        }

        Product::create($data);

        Alert::success('Success Title', 'Product created successully');

        return back();
    }

    //get product data
    public function getData($request){
        return [
              'name' => $request->name,
              'price' => $request->price,
              'description' => $request->description,
              'category_id' => $request->categoryId,
              'stock' => $request->stock,
        ];
    }

    // list data
    public function list($action = "default"){
        $products = Product::select('products.id','products.name','products.price',
                     'products.stock','products.image','products.category_id',
                     'categories.name as categories_name')
                    ->leftJoin('categories','products.category_id','categories.id')
                    ->when( $action == "lowAmt" ,function($query){
                        $query->where('products.stock','<=',3);
                    })
                    ->when( request('searchKey') ,function($query){
                        $query->whereAny( ['products.name','products.price','categories.name'] , 'like' , '%'.request('searchKey').'%' );
                    })
                    ->orderBy('products.created_at','desc')
                    ->get();
        return view('admin.product.list',compact('products'));
    }

    //delete product data
     public function delete($id){
         Product::where('id',$id)->delete();
         return back();
     }

     //edit product data
     public function edit($id){
        $categories = Category::get();
        $product = Product::where('id',$id)->first();

         return view('admin.product.edit',compact('product','categories'));
     }

     //update product data
     public function update(Request $request){
      $this->checkValidation($request,'update');
      $data = $this->getdata($request);

      if($request->hasFile("image")){
        $oldImageName = $request->productImage;

        if( file_exists( public_path('productImage/'.$oldImageName) ) ){

            unlink(public_path('productImage/'.$oldImageName));

        }
         $fileName = uniqid() . $request->file("image")->getClientOriginalName();
            $request->file("image")-> move ( public_path() . "/productImage/" , $fileName);
            $data['image'] = $fileName;


        //
      }
      else{
             $data['image'] = $request->productImage;
         }

         Product::where('id',$request->productId)->update($data);

         Alert::success('Success Title', 'Product updated successully');

         return to_route('productList');

     }
     //product detail
            public function detail($id) {
                $product = Product::select(
                                'products.*',
                                'categories.name as category_name'
                            )
                            ->leftJoin('categories', 'products.category_id', 'categories.id')
                            ->where('products.id', $id)
                            ->first();

                return view('admin.product.detail', compact('product'));
}


    //check validation

    private function checkValidation($request,$action){
       $rules = [
       // 'image' => 'required|file|mimes:png,jpg,jpeg,webp,svg,gif',
        'name' => 'required|min:2|max:30'.$request->productId,
        'categoryId' => 'required',
        'price' => 'required|numeric|min:3',
        'stock' => 'required|numeric|min:1|max:999',
        'description' => 'required|max:2000',
       ];

       $rules['image'] = $action == 'create' ? 'required|file|mimes:png,jpg,jpeg,webp,svg,gif' : 'file|mimes:png,jpg,jpeg,webp,svg,gif';

       $message = [];

       $request->validate($rules,$message);
    }
}
