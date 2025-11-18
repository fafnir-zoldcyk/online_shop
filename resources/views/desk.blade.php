@extends('template')
@section('content')
<div class="container pt-4" style="margin-bottom: 20%">
    <h1>DESCRIPTION PRODUCT</h1>
    <div class="row d-flex justify-content-center pt-3">
        <div class="col-3">
            <img src="{{ asset('storage/image/'.$product->image) }}" alt="" style="width: 100%; height:300px">
            <div class="row">
                <div class="col-3 d-flex gap-2">
                    <img src="{{ asset('assets/image/IMG_1613.webp') }}" alt="" style="width: 120%">
                    <img src="{{ asset('assets/image/IMG_1671_0a598c1f-64f6-4b72-98c7-32983dee88e9.webp') }}" alt="", style="width: 120%">
                    <img src="{{ asset('assets/image/IMG_1623.webp') }}" alt="" style="width: 120%">
                    <img src="{{ asset('assets/image/IMG_1623.webp') }}" alt="" style="width: 120%">
                </div>
            </div>
        </div>
        <div class="col-9">
                <h4>{{ $product->name }}</h4>
                <hr>
                <h3>Rp{{ $product->price }}</h3>
                <hr>
                <p>
                    <b>Category: {{ $product->category->name }}</b><br>
                    {{ $product->description }}
                </p>
                <a href="/cart/{{ Crypt::encrypt($product->id) }}" class="btn btn-primary">BUY</a>
        </div>
    </div>
</div>
@endsection
