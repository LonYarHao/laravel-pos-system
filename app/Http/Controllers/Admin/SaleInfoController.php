<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SaleInfoController extends Controller
{
    //sale info page
    public function saleList(){
        $saleOrder = Order::select('orders.*','users.name as user_name','users.nickname')
                            ->where('status',1)
                            ->leftJoin('users','orders.user_id','users.id')
                            ->when( request('searchKey') ,function($query){
                                    $query->whereAny( ['orders.order_code','users.name','users.nickname'] , 'like' , '%'.request('searchKey').'%' );
                                })
                            ->groupBy('orders.order_code')
                            ->orderBy('created_at','desc')
                            ->get();
      return view('admin.sale.list',compact('saleOrder'));
    }
}
