@extends('user.layouts.master')

@section('content')
    <div class="container-fluid py-5 mt-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header text-center text-white">
                            <h4>Contact Us</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('userStoreContact') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" class="form-control"
                                        value="{{ Auth::user()->name == null ? Auth::user()->nickname : Auth::user()->name }}" disabled>
                                </div>
                                <div class="mb-3">
                                    <input type="text" name="title" value="{{ old('title') }}"
                                        class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter Title...">
                                    @error('title')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <textarea name="message" value="{{ old('title') }}" rows="5" class="form-control @error('message') is-invalid @enderror"
                                        placeholder="Type your message here..."></textarea>
                                    @error('message')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div>
                                    <button type="submit" class="btn bg-dark text-white">Send</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
