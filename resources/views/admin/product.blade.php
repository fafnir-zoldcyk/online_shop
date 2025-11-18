@extends('Admin.template')
@section('content')
<div class="container mt-4" style="margin-bottom: 10%">
    <h4>Data Product</h4>
    <a href="/admin/create" class="btn btn-primary">New product</a>
    <hr>
    @if (Session::get('success') !== null)
    <div class="alert alert-success">
        <strong>Success</strong> {{ Session::get('success') }}
    </div>
    @endif
    <table class="table table-striped">
        <thead>
            <tr>
                <td>NO</td>
                <td>Name Product</td>
                <td>Price</td>
                <td>Description</td>
                <td>Category Name</td>
                <td>Image</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($product as $barang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $barang->name }}</td>
                <td>{{ $barang->price }}</td>
                <td>{{ $barang->description }}</td>
                <td>{{ $barang->category->name }}</td>
                <td>
                    <img src="{{ asset('storage/image/'. $barang->image) }}" alt="" width="100" height="100">
                </td>
                <td>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.edit', Crypt::encrypt($barang->id)) }}" class="btn btn-info me-2">Edit</a>
                        <a href="{{ route('admin.delete', Crypt::encrypt($barang->id)) }}" class="btn btn-danger" onclick="return confirm('Delete This Data?')">Delete</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
