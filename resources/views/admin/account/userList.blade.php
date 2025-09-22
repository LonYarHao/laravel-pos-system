@extends('admin.layouts.master')

@section('content')
    <div class="container">
        <div class=" d-flex justify-content-between my-2">
            <a href="{{ route('checkAdminList') }}"> <button class=" btn btn-sm btn-secondary  "> Admin List</button> </a>
            <div class="">
                <form action="{{ route('checkUserList') }}" method="get">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table class="table table-hover shadow-sm text-center ">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Created Date</th>
                            <th>Platform</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user as $item)
                            <tr>
                                <td>
                                    @if ($item->provider == 'simple')
                                        @if ($item->profile)
                                            <img class="img-profile img-thumbnail w-25"
                                                src="{{ asset('profile/' . $item->profile) }}" alt="profile">
                                        @else
                                            <img class="img-profile img-thumbnail w-25"
                                                src="{{ asset('default/profilePic.jpg') }}" alt="default">
                                        @endif
                                    @else
                                        @if ($item->profile)
                                            <img class="img-profile img-thumbnail w-25" src="{{ $item->profile }}"
                                                alt="profile">
                                        @else
                                            <img class="img-profile img-thumbnail w-25"
                                                src="{{ asset('default/profilePic.jpg') }}" alt="default">
                                        @endif
                                    @endif


                                    {{-- @if ($item->profile)
                                        <img class="img-profile img-thumbnail w-25" src="{{ $item->profile }}"
                                            alt="profile" src="{{ asset('profile/' . $item->profile) }}">
                                    @else
                                        <img class="img-profile img-thumbnail w-25"
                                            src="{{ asset('default/profilePic.jpg') }}" alt="default">
                                    @endif --}}
                                </td>
                                <td>{{ $item->name ?? $item->nickname }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{!! $item->address ?? '<i class="fa-solid fa-circle-xmark text-danger"></i>' !!}</td>
                                <td>{!! $item->phone ?? '<i class="fa-solid fa-circle-xmark text-danger"></i>' !!}</td>
                                <td><small>{{ $item->created_at->format('j-F-Y') }}</small></td>
                                <td>
                                    @if ($item->provider == 'google')
                                        <i class="fa-brands fa-google text-primary"></i>
                                    @elseif ($item->provider == 'github')
                                        <i class="fa-brands fa-github text-primary"></i>
                                    @elseif ($item->provider == 'simple')
                                        <i class="fa-solid fa-right-to-bracket text-primary"></i>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" onclick="deleteUser({{ $item->id }})"
                                        class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{ $user->links() }}</span>
            </div>
        </div>
    </div>
@endsection

@section('js-script')
    <script>
        function deleteUser(id) {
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
                        text: "User has been deleted.",
                        icon: "success"
                    });

                    setTimeout(() => {
                        location.href = '/admin/account/userDelete/' + id;
                    }, 1000);
                }
            });
        }
    </script>
@endsection
