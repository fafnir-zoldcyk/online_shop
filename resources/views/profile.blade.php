@extends('template')
@section('content')
    <div class="container mt-4 mb-4">
        <h4>Profile</h4>
        @if (session('pesan'))
            <div class="alert mt-4 alert-success alert-dismissible">
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                {{session('pesan')}}
            </div>
        @endif
        <hr>
        <div class="row">
            <div class="col">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="image">
                        @if ($member->image == NULL || $member->image == '-')
                            <img src="{{ asset('assets/logo/hapus.jpg')}}" width="450" height="450" alt="">
                        @else
                            <img src="{{ asset('storage/image-member/'.$member->image)}}" class="rounded-5" width="450" height="450" alt="">
                        @endif
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="mt-3">
                    <label for="name" class="form-label">Name</label>
                    <span readonly="true" type="text" name="name" id="name" class="form-control">{{ $member->name }}</span>
                </div>
                <div class="mt-3">
                    <label for="addres" class="form-label">Address</label>
                    <span readonly="true" type="text" name="address" id="address" class="form-control" value="">{{ $member->address }}</span>
                </div>
                <div class="mt-3">
                    <label for="number_phone" class="form-label">Number Phone</label>
                    <span readonly="true" type="number" min="0" name="number_phone" id="number_phone" class="form-control">{{ $member->number_phone }}</span>
                </div>
                <a class="btn btn-warning mt-3" href="{{route( Crypt::encrypt($member->id))}}">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
