<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\PaymentHistory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    //direct admin home page
    public function dashboard(){
        $totalSaleAmt = PaymentHistory::sum('total_amt');
        $orderCount = Order::whereIn('status',[0,1])->count('id');
        $registerUser = User::where('role','user')->count('id');
        $orderPending = Order::whereIn('status',[0])->count('id');
         return view('admin.dashboard.main',compact('totalSaleAmt','orderCount','registerUser','orderPending'));
    }

    //create new admin page
    public function createAdmin(){
         return view('admin.account.newAdmin');
    }

    // create new admin account
    public function createNewAdmin(Request $request){
        $this->checkAccountValidation($request);

        User::create([
          'name' => $request->name,
          'email' => $request->email,
          'password' => Hash::make($request->password),
          'role' => 'admin',
        ]);
         Alert::success('Success Title', 'created admin account successully');

         return back();
    }

    //check admin list
    public function adminList(){

        $admin =  User::select('id','name','nickname','email','address','phone','profile','created_at','role','provider')
                  ->whereIn('role',['admin','superadmin'])
                  ->when( request('searchKey') ,function($query){
                        $query->whereAny( ['name','email','address','phone','provider','role'], 'like' , '%'.request('searchKey').'%' );
                    })
                  ->paginate(3);

          return view('admin.account.adminList',compact('admin'));
    }
    //admin delete
    public function adminDelete($id){
       User::where('id',$id)->delete();
       return back();
    }

   // Check user list
public function userList()
{
    $user = User::select('id','name','nickname','email','address','phone','profile','created_at','role','provider')
                ->where('role', 'user')
                ->when(request('searchKey'), function($query) {
                    $query->whereAny(['name','email','address','phone','provider'], 'like', '%' . request('searchKey') . '%');
                })
                ->paginate(3);

    return view('admin.account.userList', compact('user'));
}

// User delete
public function userDelete($id)
{
    User::where('id', $id)->delete();
    return back();
}


    // account validation
    private function checkAccountValidation($request){
        $request->validate([
        'name' => 'required',
        'email' => 'required|unique:users,email',
        'password' => 'required|min:6|max:12',
        'confirmPassword' => 'required|min:6|max:12|same:password',
       ]);
    }
}
