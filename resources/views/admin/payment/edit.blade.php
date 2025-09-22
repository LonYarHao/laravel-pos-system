@extends('admin.layouts.master')

@section('content')
<div class="col-md-6 offset-md-3">
    <div class="card shadow-sm p-4">
        <form action="{{ route('paymentUpdate', $payment->id) }}" method="POST">
            @csrf
            <div class="form-group mb-2">
                <input type="text" name="account_number" class="form-control" value="{{ old('account_number', $payment->account_number) }}" placeholder="Account Number">
                @error('account_number') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-2">
                <input type="text" name="account_name" class="form-control" value="{{ old('account_name', $payment->account_name) }}" placeholder="Account Name">
                @error('account_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <select name="type" class="form-control">
                    <option value="">Select Type</option>
                    @foreach (['KBZ', 'AYA', 'CB', 'Wave'] as $type)
                        <option value="{{ $type }}" {{ (old('type', $payment->type) == $type) ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-primary w-100">Update</button>
        </form>
    </div>
</div>
@endsection

