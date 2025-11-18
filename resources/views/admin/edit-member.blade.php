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
            <form action="{{ route('admin.update-member', Crypt::encrypt($member->id)) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3 mt3">
                    <label for="name" class="form-label">Name </label>
                    <input type="text" name="name" id="name" value="{{ $member->name }}" class="form-control">
                </div>
                <div class="mb-3 mt3">
                    <label for="email" class="form-label"> Email</label>
                    <input type="email" name="email" id="email" class="form-control" min="0" value="{{ $member->user->email }}">
                </div>
                <div class="mb-3 mt3">
                    <label for="number_phone" class="form-label">Number</label>
                    <textarea type="number" name="number_phone" id="number_phone" class="form-control">{{ $member->number_phone }}</textarea>
                </div>
                <div class="mb-3 mt3">
                    <label for="address" class="form-label">Address</label>
                    <textarea type="text" name="address" id="address" class="form-control">{{ $member->address }}</textarea>
                </div>
                <div class="mb-3 mt3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" min="0">
                </div>
                 <div class="mb-3 mt3">
                    <label for="level" class="form-label">Label</label>
                    <td><select name="level" id="level">
                            <option value="Member">Member</option>
                            <option value="Admin">Admin</option>
                     </select>
                </td>
                 </div>
                 <div class="mb-3 mt3">
            <label for="image" class="form-label">Image Product</label><br>
            <img src="{{ asset('storage/foto/'.$member->image) }}" alt="" style="width: 100px; height:150px">
            <input type="file" name="image" id="image" class="form-control mt-3">
             </div>
                <div class="mb-3 mt-3">
                    <input type="submit" value="UPDATE" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
