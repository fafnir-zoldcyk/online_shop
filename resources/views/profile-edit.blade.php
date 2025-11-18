@extends('template')
@section('content')
    <div class="container mt-3">
        <h4>Edit Profile</h4>
        <hr>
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
        <form action="{{ route('profile.update', Crypt::encrypt($member->id)) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col">
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="image">
                            @if ($member->image == NULL || $member->image == '-')
                                <img src="{{ asset('assets/logo/IMG-20221030-WA0005.jpg')}}" width="450" height="450" alt="">
                            @else
                                <img src="{{ asset('storage/image-member/'.$member->image)}}" class="rounded-5" width="450" height="450" alt="">
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="mt-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $member->name }}">
                    </div>
                    <div class="mt-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" name="address" id="address" class="form-control" value="{{ $member->addres }}">
                    </div>
                    <div class="mt-3">
                        <label for="number_phone" class="form-label">Number Phone</label>
                        <input type="number" min="0" name="number_phone" id="number_phone" class="form-control" value="{{ $member->number_handphone }}">
                    </div>
                    <div class="mt-3">
                        <label for="image" class="form-label">Upload Image</label><br>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>
                    <div class="mt-4">
                        <input type="submit" class="btn btn-dark w-100" value="Save">
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
