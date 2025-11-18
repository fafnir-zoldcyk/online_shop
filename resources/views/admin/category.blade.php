@extends('Admin.template')
@section('content')
<div class="container mt-4" style="margin-bottom: 10%">
    <h4>Data Category</h4>
    <a href="/category/create" class="btn btn-primary">New product</a>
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
                <td>Image</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($category as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td>
                    <img src="{{ asset('storage/picture/'. $item->image) }}" alt="" width="100" height="100">
                </td>
                <td>
                    <a href="{{ route('admin.edit-category', Crypt::encrypt($item->id)) }}" class="btn btn-info" >Edit</a>
                    <a href="{{ route('admin.category-delete', Crypt::encrypt($item->id)) }}" class="btn btn-danger" onclick="return confirm('Delete This Data?')">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
