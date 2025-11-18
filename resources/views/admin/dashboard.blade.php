@extends('admin.template')
@section('content')
<div class="container mt-4"  style="margin-bottom: 10%">
    <h4>Dashboard</h4>
    <hr>
    <div class="container mt-4 mb-4" >
        <div class="d-flex justify-content-around">
            <div class="d-md-flex gap-3">
                <div class="card bg bg-info" style="width: 300px">
                    <div class="card-body d-flex align-items-center justify-content-between text-white">
                        <i class="fa-solid fa-box" style="font-size: 50px"></i>
                        <div class="item-count text-end">
                            <h1>{{ $product->count() }}</h1>
                            <h6>Data Product</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-md-flex gap-3">
                <div class="card bg bg-light" style="width: 300px">
                    <div class="card-body d-flex align-items-center justify-content-between text-black">
                        <i class="fa-solid fa-users" style="font-size: 50px"></i>
                        <div class="item-count text-end">
                            <h1>{{ $member->count() }}</h1>
                            <h6>Data Member</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-md-flex gap-3">
                <div class="card bg bg-primary" style="width: 300px">
                    <div class="card-body d-flex align-items-center justify-content-between text-white">
                        <i class="fa-solid fa-layer-group" style="font-size: 50px"></i>
                        <div class="item-count text-end">
                            <h1>{{ $category->count() }}</h1>
                            <h6>Data Category</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-md-flex gap-3">
                <div class="card bg bg-secondary" style="width: 300px">
                    <div class="card-body d-flex align-items-center justify-content-between text-white">
                        <i class="fa-solid fa-clipboard-check" style="font-size: 50px"></i>
                        <div class="item-count text-end">
                            <h1>{{ $invoice->count() }}</h1>
                            <h6>Data Invoice</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="container d-flex flex-column">
            <div class="rounded bg-light p-4">
                <h3>Product</h3>
                <div class="mb-2" style="overflow-y: scroll; height: 80px;">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($product as $item)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{ $item->name }}</td>
                                <td>Rp. {{number_format($item->price,0,",",".") }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="rounded bg-light p-4">
                <h3>Kategori</h3>
                <div class="mb-2" style="overflow-y: scroll; height: 400px;">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Image</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($category as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>
                                    <img class="card-img-top" style="height: 100px; width: 100px" src="{{ asset('storage/picture/'. $item->image) }}" alt="">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="rounded bg-light p-4">
                <h3>Member</h3>
                 <div class="mb-2" style="overflow-y: scroll; height: 80px;">
                     <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Name</th>
                                <th>No Phone</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($member as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->number_phone }}</td>
                                <td>{{ $item->address }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                     </table>
                 </div>
            </div>
            <hr>
             <div class="rounded bg-light p-4">
                <h3>Invoice</h3>
                 <div class="mb-2" style="overflow-y: scroll; height: 80px;">
                     <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Id Member</th>
                                <th>Tanggal berakhir</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->members_id }}</td>
                                <td>{{ $item->expired_date }}</td>
                                <td>
                                    @if ($item->status == 0)
                                        {{ 'Menunggu Proses' }}
                                    @else
                                        {{ 'Bayaran Lunas' }}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                     </table>
                 </div>
            </div>
        </div>
    </div>
</div>
@endsection
