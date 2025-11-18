@extends('templatelog')
@section('konten')
<head>

</head>
<body>
    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="container p-5 rounded-5 border" style="width: 550px">
             <div class="d-flex flex-column justify-content-center " style="width: 100%; height: 100%;">
            <h4 style="text-align: center">Login</h4>
            <hr>
            <div class="container">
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
            <form action="/member/auth" method="POST">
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
                <div class="d-flex justify-content-center text-center">
                    <label for="">No Have Account? <a style="text-decoration:none" href="/member/register">Register</a></label>
                </div>
            </form>
             </div>
        </div>
        </div>
    </div>
</body>
@endsection
