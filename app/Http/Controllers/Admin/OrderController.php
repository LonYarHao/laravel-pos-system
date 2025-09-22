<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\OrderController;

class OrderController extends Controller
{
    // order list page
    public function orderList(){
        $orderList = Order::select('orders.id','orders.user_id','orders.order_code','orders.created_at','orders.status','users.name','users.nickname','products.stock','orders.count')
                    ->leftJoin('users','orders.user_id','users.id')
                    ->leftJoin('products','orders.product_id','products.id')
                    ->groupBy('order_code')
                    ->orderBy('orders.created_at','desc')
                    ->get();

        // dd($orderList->toArray());
        return view('admin.order.list',compact('orderList'));
    }

    // order detail page
    public function orderDetail($orderCode){
        $order = Order::select('orders.id as order_id','orders.order_code','orders.created_at','orders.count as order_count','products.id as product_id','products.name as product_name','products.image','products.price','products.stock','users.name as user_name','users.nickname','users.phone','users.address')
                        ->leftJoin('products','orders.product_id','products.id')
                        ->leftJoin('users','orders.user_id','users.id')
                        ->where('orders.order_code',$orderCode)
                        ->get();



         $paymentHistory = PaymentHistory::select('payment_histories.*','payments.type as payment_type')
                                           ->leftJoin('payments','payments.id','payment_histories.payment_method')
                                           ->where('order_code',$orderCode)
                                           ->first();
                    //    dd($order->toArray());

        $status = true ;

        foreach($order as $item){
           if($item->order_count <= $item->stock){
                $status = true;
           }else{
               $status = false;
               break;
           }
        }
        //  dd($status);
      return view('admin.order.details',compact('order','paymentHistory','status'));
    }

    //order reject
    public function orderReject(Request $request){
       Order::where('order_code',$request->orderCode)->update([
         'status' => 2
       ]);
       return response()->json([
          'status' => 'success',
          'message' => 'order rejected successfully'
       ],200);
    }
    // order status change
    public function orderStatusChange(Request $request){
        Order::where('order_code',$request->order_code)->update([
                'status' => $request->status
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'order rejected successfully'
            ],200);
    }

    //order confirm
    public function orderConfirm(Request $request){
        Order::where('order_code',$request[0]['orderCode'])->update([
                'status' => 1
            ]);

            foreach($request->all() as $item){
             Product::where('id',$item['productId'])->decrement('stock',$item['count']);
            }
             return response()->json([
                'status' => 'success',
                'message' => 'order accepted successfully'
            ],200);
    }
}
