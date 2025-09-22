<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    // Show list page
   public function list()
{
    $payments = Payment::orderBy('created_at', 'desc')
                 ->when( request('searchKey') ,function($query){
                  $query->whereAny( ['account_number','account_name','type'], 'like' , '%'.request('searchKey').'%' );
                    })
                  ->paginate(3);
    return view('admin.payment.list', compact('payments'));
}


    // Show create page
    public function createPage()
    {
        $types = ['KBZ', 'AYA', 'CB', 'Wave'];
        return view('admin.payment.list', compact('types'));
    }

    // Create payment
    public function create(Request $request)
    {
        $this->checkValidation($request);

        Payment::create([
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'type'           => $request->type,
        ]);

        Alert::success('Success', 'Payment created successfully');
        return redirect()->route('paymentList');
    }

    // Show edit page
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $types = ['KBZ', 'AYA', 'CB', 'Wave'];
        return view('admin.payment.edit', compact('payment', 'types'));
    }

    // Update payment
    public function update(Request $request, $id)
    {
        $this->checkValidation($request);

        Payment::where('id', $id)->update([
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'type'           => $request->type,
        ]);

        Alert::success('Success', 'Payment updated successfully');
        return redirect()->route('paymentList');
    }

    // Delete payment
    public function delete($id)
    {
        Payment::where('id', $id)->delete();
        return back();
    }

    // Validation
    private function checkValidation($request)
    {
        $request->validate([
            'account_number' => 'required|string|max:100',
            'account_name'   => 'required|string|max:100',
            'type'           => 'required|string|in:KBZ,AYA,CB,Wave',
        ]);
    }
}


