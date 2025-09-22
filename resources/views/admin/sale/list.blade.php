@extends('admin.layouts.master')

@section('content')
    <div class="container py-3">
        <!-- Search bar row -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div></div>
            <div>
                <form action="" method="get" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="searchKey" value="" class="form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class="btn bg-dark text-white">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Alert -->
        <div class="row mb-3">
            <div class="col-12 col-md-6">
                <div class="alert alert-warning alert-dismissible fade show py-2" role="alert">
                    <strong><i class="fa-solid fa-triangle-exclamation"></i></strong>
                    You can click order code for more order details
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Date</th>
                        <th>Order Code</th>
                        <th>Customer Name</th>
                        <th>Order Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($saleOrder as $item)
                        <tr>
                            <td>{{ $item->created_at->format("j-F-Y") }}</td>
                            <td class="fw-semibold"><a href="{{ route('adminOrderDetail', $item->order_code) }}">  {{ $item->order_code }}</a> </td>
                            <td>{{ $item->user_name == null ? $item->nickname : $item->user_name }}</td>
                            <td>
                                <i class="fa-solid fa-check text-success"></i>
                            </td>
                            <td>
                                <span class="badge bg-success px-3 py-2">Success</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

