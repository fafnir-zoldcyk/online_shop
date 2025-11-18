@extends('template')
@section('content')
<style>
    a{
        text-decoration: none;
        color: #0000;
    }
</style>
<div class="container">
    <h1>Product</h1>
     <ul class="nav nav-pills d-flex justify-content-center pb-5">
                @foreach ($category as $key =>$item)
                <li class="nav-item">
                    <a class="nav-link {{ $key==0?'active':'' }}" data-bs-toggle="pill" href="#product{{ $item->id }}" >{{ $item->name }}</a>
                </li>

                @endforeach
                  </ul>
            <div class="tab-content">
                @foreach ($category as $key => $item_category)
                <div class="tab-pane container  {{ $key==0?'active':'' }}" id="product{{ $item_category->id }}">
                    <div class="d-flex gap-2">
                        @foreach ($item_category->product as $item)
                        {{-- <a href="{{ route('product.detail',Crypt::encrypt($item->id)) }}"> --}}
                            <div class="card" style="width:400px">
                                <img class="card-img-top" style="height: 300px" src="{{ asset('storage/image/'. $item->image) }}" alt="Card image">
                                <div class="card-body">
                                    <h4 class="card-title">{{ $item->name }}</h4>
                                    <p class="card-text">{{ $item->description }}</p>
                                    <label for="" class="bg bg-success p-1 text-white rounded">Rp. {{number_format($item->price,0,",",".") }}</label>
                                    <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-primary">BUY</a>
                                </div>
                            </div>
                        {{-- </a> --}}
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
</div>
@endsection
