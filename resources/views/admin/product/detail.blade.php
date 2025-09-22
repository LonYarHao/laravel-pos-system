@extends('admin.layouts.master')

@section('content')
    <div class="container py-4">
         <div class="row">
                        <div class="col">
                            <a href="{{ route('productList') }}" class="btn btn-sm bg-primary text-white rounded shadow-sm">Back</a>
                        </div>
                    </div>
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm border-0 rounded">
                    <div class="card-header bg-primary text-white fw-semibold">
                        Product Details
                    </div>
                    <div class="card-body">
                        <form action="{{ route('productDetail', $product->id) }}" method="get" enctype="multipart/form-data">
                            <div class="row">

                                <!-- Image Column -->
                                <div class="col-md-4 text-center mb-3">
                                    <img class="img-thumbnail" style="max-width: 180px;"
                                         src="{{ asset('productImage/' . $product->image) }}"
                                         alt="Product Image">
                                </div>

                                <!-- Details Column -->
                                <div class="col-md-8">
                                    <div class="mb-2">
                                        <label class="form-label fw-semibold small">Name</label>
                                        <input type="text" class="form-control form-control-sm" value="{{ $product->name }}" disabled>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-semibold small">Category</label>
                                        <input type="text" class="form-control form-control-sm" value="{{ $product->category_name }}" disabled>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-semibold small">Price</label>
                                        <input type="text" class="form-control form-control-sm" value="{{ $product->price }}" disabled>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-semibold small">Stock</label>
                                        <input type="text" class="form-control form-control-sm" value="{{ $product->stock }}" disabled>
                                    </div>

                                    <div>
                                        <label class="form-label fw-semibold small">Description</label>
                                        <textarea class="form-control form-control-sm" rows="3" disabled>{{ $product->description }}</textarea>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



