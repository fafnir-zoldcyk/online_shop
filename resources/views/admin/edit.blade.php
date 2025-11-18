@extends('Admin.template')
@section('content')
<div class="d-flex align-items-center justify-content-center vh-100">
        <div class="container p-5 rounded-5 border" style="width: 550px">
         <div class="d-flex flex-column justify-content-center " style="width: 100%; height: 100%;">
    <h4>Edit Product</h4>
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Validate Invalid</strong>
        @foreach ($errors->all() as $item)
        <ul>
            <li>{{ $item }}</li>
        </ul>
        @endforeach
    </div>
    @endif
    <hr>
    <form action="{{ route('admin.update', Crypt::encrypt($product->id)) }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name Product</label>
            <input type="text" name="name" id="name" value="{{ $product->name }}" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="price" class="form-label">Price Product</label>
            <input type="number" name="price" id="price" value="{{ $product->price }}" class="form-control" min="0">
        </div>
        <div class="mb-3 mt3">
            <label for="description" class="form-label">Description Product</label>
            <textarea type="text" name="description" id="description" class="form-control">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3 mt3">
            <label for="image" class="form-label">Image Product</label><br>
            <img src="{{ asset('storage/picture/'.$product->image) }}" alt="" style="width: 100px; height:150px">
            <input type="file" name="image" id="image" class="form-control mt-3">
        </div>
        <div class="mb-3 mt3">
            <label for="categories_id" class="form-label">Category product</label>
            <select name="categories_id" id="categories_id" class="form-select">
                 @foreach ($category as $item)
                <option value="{{ $item->id }}"{{ $item->id == $product->categories_id ? 'selected' : '' }}>{{ $item->name }}</option>
                 @endforeach
            </select>
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="UPDATE" class="btn btn-primary w-100">
        </div>
    </form>
</div>
</div>
</div>
@endsection
