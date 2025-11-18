@extends('templatelog')
@section('konten')
<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="container p-5 rounded-5 border" style="width: 550px;">
        <div class="d-flex flex-column align-items-center justify-content-center" style="width: 100%; height: 100%;">
            <h4 class="mb-4">Register</h4>
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Validate Invalid</strong>
                <ul>
                    @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <div class="container">
                @if (session('pesan'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <strong>{{session('pesan')}}</strong>
                    </div>
                @endif
                <form action="/member/register" method="POST" enctype="multipart/form-data">
                    @csrf
                        <div class="mb-2 d-flex flex-column">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control">
                        </div>
                        <div class="mb-4 d-flex flex-column">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" name="address" id="address" class="form-control">
                        </div>
                        <div class="mb-4 d-flex flex-column">
                            <label for="number_phone" class="form-label">Number phone</label>
                            <input type="number" min="0" name="number_phone" id="number_phone" class="form-control">
                        </div>
                        <div class="mb-4 flex-column">
                            <label for="email" class="col-sm-2 col-form-label">Email</label>
                            <input type="email" name="email" class="form-control" id="email">
                        </div>
                        <div class="mb-4 d-flex flex-column">
                            <label for="password" class="col-sm-2 col-form-label">Password</label>
                            <input type="password" name="password" class="mb-2 form-control" id="password">
                        </div>
                        <div class="mb-4">
                            <button class="btn rounded-3 w-100" style="background-color: rgb(61, 144, 215); color: white;">Register</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
