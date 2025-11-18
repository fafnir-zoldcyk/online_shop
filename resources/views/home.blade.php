@extends('template')
@section('content')
<body>
    <div class="container" style="margin-bottom: 150px">
        <form class="d-flex p-3">
             <input class="form-control me-2" type="text" placeholder="Search">
             <button class="btn btn-primary" type="button">Search</button>
           </form>
        <div class="mt-4 p-5 bg-dark text-white rounded mb-4">
            <h1>Toko Fauziah</h1>
            <p><b>Toko Fauziah</b> adalah pilihan terbaik untuk memenuhi segala kebutuhan perlengkapan belajar Anda. Kami menyediakan berbagai macam alat
                tulis, buku, dan perlengkapan sekolah dengan kualitas terbaik dan harga terjangkau.
                Dengan produk yang lengkap dan pelayanan yang ramah, Fauziah siap mendukung proses belajar Anda menjadi lebih nyaman dan menyenangkan.</p>
            </div>
        <div id="demo" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/logo/1fc86c244b1c1cab2d2fc98462717072.jpg') }}"  style="height: 400px" alt="Pen" class="d-block w-100 h-60">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/logo/hap.jpg') }}" style="height: 400px" alt="Pulpen" class="d-block w-100 h-60">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/logo/pen.jpg') }}"  style="height: 400px" alt="Cut" class="d-block w-100 h-60">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
         <div class="container mt-4">
            <h3>Best Seller</h3>
        <div class="tab-content mt-4 d-flex justify-content-center">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach ($product as $item)
                <div class="col md-4 mb-4">
                        <a href="{{ route('product.detail',Crypt::encrypt($item->id)) }}" style="text-decoration: none;" class="text-black">
                        <div class="card h-100 d-flex flex-column" style="width:400px">
                            <img class="card-img-top" style="height: 300px" src="{{ asset('storage/image/'. $item->image) }}" alt="Card image">
                            <div class="card-body d-flex flex-column">
                                <h4 class="card-title">{{ $item->name }}</h4>
                                    {{-- <p class="card-text ">{{ $item->description }}</p> --}}
                                    <label for="" class="mb-3 mt-3">Rp. {{number_format($item->price,0,",",".") }}</label>
                                    <a href="/cart/{{ Crypt::encrypt($item->id) }}" class="btn btn-primary">BUY</a>
                            </div>
                        </div>
                    </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    </div>
</body>
@endsection
