@extends('user.layouts.master')

@section('content')
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-8 offset-2">
                <div class="card mt-5">
                    <div class="card-body shadow mt-5">
                        <div class="div"><a class="btn btn-secondary rounded shadow-sm btn-sm" href="{{ route('userProfileEdit') }}">back </a></div>
                        <form action="{{ route('userProfileChangePasswordAction') }}" method="post" class="p-3 rounded"
                            id="changePasswordForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Old Password</label>
                                <input type="password" name="oldPassword"
                                    class="form-control @error('oldPassword') is-invalid @enderror"
                                    placeholder="Enter Old Password...">
                                @error('oldPassword')
                                    <small class="invalid-feedback"> {{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="newPassword"
                                    class="form-control @error('newPassword') is-invalid @enderror"
                                    placeholder="Enter New Password...">
                                @error('newPassword')
                                    <small class="invalid-feedback"> {{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirmPassword"
                                    class="form-control @error('confirmPassword') is-invalid @enderror"
                                    placeholder="Enter Confirm Password...">
                                @error('confirmPassword')
                                    <small class="invalid-feedback"> {{ $message }}</small>
                                @enderror
                            </div>

                            <div class="">
                                <input type="submit" value="Change" class="btn bg-dark text-white">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
