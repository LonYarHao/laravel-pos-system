<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Rating;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    //direct user Home Page
    public function userHome(){
        $products = Product::select('products.id','products.name','products.price','products.description','products.category_id','products.image','categories.name as category_name')
                             ->leftJoin('categories','products.category_id','categories.id')
                             ->when( request('categoryId'), function($query){
                                $query->where('products.category_id',request('categoryId'));
                             })
                              ->when( request('searchKey'), function($query){
                                $query->where('products.name','like','%'.request('searchKey').'%');
                             })
                             // min true | max true
                             ->when( request('minPrice') != null && request('maxPrice') != null, function($query){
                               $query->whereBetween('products.price',[request('minPrice'),request('maxPrice')]);
                             })
                             // min true , mas false
                             ->when( request('minPrice') != null && request('maxPrice') == null, function($query){
                               $query->where( 'products.price','>=', request('minPrice'));
                             })
                             // min false, max true
                             ->when( request('minPrice') == null && request('maxPrice') != null, function($query){
                              $query->where( 'products.price','<=', request('maxPrice'));
                             })

                             ->when( request('sortingType'), function($query){
                                $sortingRules = explode(",",Request('sortingType'));
                                $query->orderBy( 'products.'.$sortingRules[0],$sortingRules[1] );  //[0]-> filedname,[1]->ascs/desc
                             })
                             ->get();

        $categories = Category::select('id','name')->get();
        return view('user.home',compact('products','categories'));
    }

    // show user Product details
    public function productDetails($id){
        $product = Product::select('products.id','products.name','products.price','products.description','products.category_id','products.stock','products.image','categories.name as category_name')
                             ->leftJoin('categories','products.category_id','categories.id')
                              ->where('products.id', $id)
                             ->first();

        // $productList = Product::select('products.id','products.name','products.price','products.description','products.category_id','products.image','categories.name as category_name')
        //                         ->leftJoin('categories','products.category_id','categories.id')
        //                         ->get();

        $comments = Comment::select('comments.id as comment_id','comments.message','comments.created_at','users.id as user_id','users.profile','users.name','users.nickname', 'users.provider')
                             ->where('comments.product_id',$id)
                             ->leftJoin('users','users.id','comments.user_id')
                             ->orderBy('comments.created_at','desc')
                             ->get();

        $stars = number_format(Rating::where('product_id',$id)->avg('message'));

        $userRating = number_format(Rating::where('product_id',$id)->where('user_id',Auth::user()->id)->value('message'));


        return view('user.layouts.details',compact('product','comments','stars','userRating'));
    }

    //user comment
    public function comment(Request $request){
        Comment::create([
           'product_id' => $request->productId,
           'user_id'    => Auth::user()->id,
           'message'    => $request->comment,
        ]);
        Alert::success('Success Title', 'comment posted successully');
        return back();
    }
    //comment delete
    public function commentDelete($id){
      Comment::where('id',$id)->delete();
      return back();
    }
    //rating
    public function rating(Request $request){
        Rating::updateOrCreate([
            'user_id' => Auth::user()->id,
            'product_id' => $request->productId,
        ],

        [
            'product_id' => $request->productId,
            'user_id'    => Auth::user()->id,
            'message'    => $request->productRating,

        ]);

            Alert::success('Success Title', 'rating successully');
            return back();
    }

    //  card page
    public function cart(){

        $cart = Cart::select('carts.id as cart_id','carts.qty','products.id as product_id','products.image','products.name','products.price')
                    ->leftJoin('products','carts.product_id','products.id')
                    ->where('carts.user_id',Auth::user()->id)
                    ->get();


        $total = 0;
        foreach( $cart as $item){
            $total += $item->price * $item->qty;
        }

        return view('user.layouts.cart',compact('cart','total'));
    }

    // add to card
    public function addToCard(Request $request){
       Cart::create([
        'user_id' => $request->userId,
        'product_id' => $request->productId,
        'qty' =>$request->qty,
       ]);

       Alert::success('Add to Cart Success', 'added to card successully');
       return back();
    }

    //cart delete
    public function cartDelete(Request $request)
    {
        $cartId = $request->cartId;

        Cart::where('id', $cartId)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'cart deleted successfully'
        ]);
    }
    // payment Page
    public function paymentPage(){
        $paymentAcc = Payment::select('id','account_number','account_name','type')->orderBy("type",'asc')->get();
        $orderTemp = Session::get('tempCart');

        // dd($orderTemp);
        return view('user.layouts.payment',compact('paymentAcc','orderTemp'));
    }

    // temp storage
    public function tempStorage(Request $request){
        $orderTemp = [];

        foreach ( $request->all() as $item){
          array_push( $orderTemp,[
            "product_id" => $item['product_id'],
            "user_id"    => $item['user_id'],
            "count"      => $item['count'],
            "status"     => $item['status'],
            "order_code" => $item['order_code'],
            "totalAmt" => $item['totalAmt']
          ]);
        }


        Session::put('tempCart', $orderTemp);

        return response()->json([
            'status' => 'success',
            'message' => 'temp storage successfully'
        ],200);

    }
    //order page
    public function order(Request $request){
      $request->validate([
        'name' => 'required|min:2|max:30',
        'phone' => 'required|numeric|min:10',
        'address' => 'required|max:2000',
        'paymentType' => 'required',
        'payslipImage' => 'required|file|mimes:jpeg,png,jpg,gif',
      ]);
      $orderTemp = Session::get('tempCart');

      $paymentHistoryData = [
            'user_name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->paymentType,
            'order_code' => $request->orderCode,
            'total_amt' => $request->totalAmount,
      ];

      if($request->hasFile("payslipImage")){
            $fileName = uniqid() . $request->file("payslipImage")->getClientOriginalName();
            $request->file("payslipImage")-> move ( public_path() . "/payslipImage/" , $fileName);
            $paymentHistoryData['payslip_image'] = $fileName;
        }
        PaymentHistory::create($paymentHistoryData);
        // Order::create($orderTemp);

        foreach($orderTemp as $item){
            Order::create([
              'product_id' => $item['product_id'],
              'user_id' => $item['user_id'],
              'count' => $item['count'],
              'status' => $item['status'],
              'order_code' => $item['order_code'],
            ]);
            Cart::where('user_id',$item['user_id'])->where('product_id',$item['product_id'])->delete();
        }


       Alert::success('Thank you for your order!', 'ordered successully');
       return to_route('userOrderList');
    }
    //order list
    public function orderList(){
        $orderList = Order::where('user_id',Auth::user()->id)
                            ->groupBy('order_code')
                            ->orderBy('created_at','desc')
                            ->get();

        //  dd($orderList->toArray());
      return view('user.layouts.orderList',compact('orderList'));
    }


    //contact page
    public function contactPage(){
        return view('user.layouts.contact');
    }
    // Store Contact
    public function storeContact(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

    Contact::create([
        'user_id' => Auth::user()->id,
        'title' => $request->title,
        'message' => $request->message,
    ]);

    Alert::success('contact Success', 'message being sent successully');
    return back();
}


}
