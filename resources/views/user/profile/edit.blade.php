@extends('user.layouts.master')

@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid mt-5">

        <!-- Profile Edit Card -->
        <div class="card shadow mb-4 col mt-5">
            <div class="card-header py-3 mt-5">
                <h6 class="m-0 font-weight-bold text-primary">
                    User Profile ( <span class="text-danger">{{ Auth::user()->role }}</span> )
                </h6>
            </div>

            <form action="{{ route('userProfileUpdate') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        {{-- Profile Image --}}
                        <div class="col-3 text-center">
                            <img class="img-profile img-thumbnail w-50 rounded" id="output"
                                src="{{ Auth::user()->provider == 'simple' ? asset(Auth::user()->profile ? 'profile/' . Auth::user()->profile : 'default/profilePic.jpg') : Auth::user()->profile ?? asset('default/profilePic.jpg') }}"
                                style="width: 100%; height: auto;">

                            <input type="file" name="image" accept="image/*"
                                class="form-control mt-2 @error('image') is-invalid @enderror" onchange="loadFile(event)">
                            @error('image')
                                <small class="invalid-feedback"> {{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Profile Info --}}
                        <div class="col">

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', Auth::user()->name ?? Auth::user()->nickname) }}"
                                            placeholder="Name...">
                                        @error('name')
                                            <small class="invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="text" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', Auth::user()->email) }}" placeholder="Email...">
                                        @error('email')
                                            <small class="invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', Auth::user()->phone) }}" placeholder="09xxxxxx">
                                        @error('phone')
                                            <small class="invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="address"
                                            class="form-control @error('address') is-invalid @enderror"
                                            value="{{ old('address', Auth::user()->address) }}" placeholder="Address">
                                        @error('address')
                                            <small class="invalid-feedback"> {{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="div">
                                <div class="col">
                                    <a href="{{ route('userProfileChangePassword') }}" class="  my-2 ">Forgot password</a>
                                </div>
                            </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
