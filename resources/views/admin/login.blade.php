@extends('admin.templatelog')
@section('konten')
<body>
    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="container p-5 rounded-5 border" style="width: 550px">
             <div class="d-flex flex-column justify-content-center " style="width: 100%; height: 100%;">
                <h4 style="text-align: center">Login</h4>
                <hr>
                <div class="container" style="margin-bottom: 10%">
                        @if (session('message'))
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                {{session('message')}}
                            </div>
                        @endif
                        @if (session('messageregist'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                {{session('messageregist')}}
                            </div>
                        @endif
                <form action="/admin/auth" method="POST">
                @csrf
                    <div class="mb-4 mt-3 flex-column">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email">
                    </div>
                    <div class="mb-4  flex-column">
                        <label for="password">Password:</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter Password">
                    </div>
                    <div class="mb-4">
                        <button type="submit" class="btn btn-primary" style="width: 100%">Login</button>
                    </div>
                </form>
                </div>
             </div>
        </div>
    </div>
</body>
@endsection
