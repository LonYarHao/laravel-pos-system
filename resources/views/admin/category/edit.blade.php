@extends('admin.layouts.master')

@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Category List</h1>
        </div>

        <div class="">
            <div class="row">
                <div class="col-4 offset-4">
                    <div class="card">
                        <div class="card-title">
                            <a href="{{ route('categoryList') }}"
                                class="btn btn-sm bg-dark rounded mt-2 mx-2 shadow-sm text-white">back</a>
                        </div>
                        <div class="card-body shadow">
                            <form action="{{ route('categoryUpdate', $category->id ) }}" method="get" class="p-3 rounded">
                                @csrf
                                <input type="text" name="categoryName"
                                    value="{{ old('categoryName', $category->name) }}"
                                    class=" form-control @error('categoryName') is-invalid @enderror "
                                    placeholder="Category Name...">
                                @error('categoryName')
                                    <small class="invalid-feedback"> {{ $message }}</small>
                                @enderror
                                <input type="submit" value="Update" class="btn btn-outline-primary mt-3">
                            </form>
                        </div>
                    </div>
                </div>


            </div>
        </div>

    </div>
@endsection
