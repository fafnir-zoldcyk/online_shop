@extends('template')
@section('content')
<style>
    a{
        text-decoration: none;
        color: #0000;
    }
</style>
<div class="container">
    <div class="mt-4">

        <h1>Category</h1>
        <div class="tab-content mt-5">
            <div class="d-flex gap-4">
                @foreach ($category as $item)
                <div class="card" style="width:400px">
                     <a href="{{ route('product-category', $item->id) }}" style="text-decoration: none; color: inherit;">
            <img src="{{ asset('storage/picture/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}">
            <div class="card-body text-center">
                <h5 class="card-title">{{ $item->name }}</h5>
            </div>
        </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
