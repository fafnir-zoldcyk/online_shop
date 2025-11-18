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
                <form action="{{ route('admin.update-category', Crypt::encrypt($category->id)) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 mt3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" value="{{ $category->name }}" class="form-control">
                    </div>
                    <div class="mb-3 mt3">
                        <label for="image" class="form-label">Image Product</label>
                        <img src="{{ asset('storage/picture/'.$category->image) }}" alt="" style="width: 100px; height:150px">
                        <input type="file" name="image" id="image" class="form-control">
                    </div>

                    <div class="mb-3 mt-3">
                        <input type="submit" value="UPDATE" class="btn btn-primary w-100">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
