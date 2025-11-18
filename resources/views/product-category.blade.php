@extends('template')
@section('content')
    <div class="container">
       <div class="container mt-4">
        <h2>Produk untuk kategori: {{ $category->name }}</h2>
        <div class="row mt-3">
            @foreach ($product as $item)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('storage/image/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->name }}</h5>
                            <p class="card-text">Rp. {{ number_format($item->price, 0, ',', '.') }}</p>
                            <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-primary">Buy</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div>
@endsection
