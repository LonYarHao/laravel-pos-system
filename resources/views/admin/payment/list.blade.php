@extends('admin.layouts.master')

@section('content')
    <div class="row">
        {{-- Create Form --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <form action="{{ route('paymentCreate') }}" method="POST">
                    @csrf

                    <div class="form-group mb-2">
                        <input type="text" name="account_number" class="form-control" placeholder="Account Number..."
                            value="{{ old('account_number') }}">
                        @error('account_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-2">
                        <input type="text" name="account_name" class="form-control" placeholder="Account Name..."
                            value="{{ old('account_name') }}">
                        @error('account_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <select name="type" class="form-control">
                            <option value="">Select Type</option>
                            @foreach (['KBZ', 'AYA', 'CB', 'Wave'] as $type)
                                <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                    {{ $type }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100">Create</button>
                </form>
            </div>
        </div>



        {{-- Table List --}}
        <div class="col-md-8">
            {{-- <div class="input-group offset-8 col-4 my-2 px-1">
                <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                    placeholder="Enter Search Key...">
                <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div> --}}
            <table class="table table-bordered table-hover shadow-sm">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Account</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->account_number }}</td>
                            <td>{{ $payment->account_name }}</td>
                            <td>{{ $payment->type }}</td>
                            <td>{{ $payment->created_at->format('d-M-Y') }}</td>
                            <td>
                                <a href="{{ route('paymentEditPage', $payment->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteProcess({{ $payment->id }})" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $payment->id }}"
                                    action="{{ route('paymentDelete', $payment->id) }}" method="POST" class="">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $payments->links() }}
            </div>

        </div>
    </div>
@endsection

@section('script')

@section('js-script')
    <script>
        function deleteProcess($id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success"
                    });

                    setInterval(() => {
                        location.href = '/admin/payment/delete/' + $id
                    }, 1000);
                }
            });
        }
    </script>
@endsection

</script>
@endsection
