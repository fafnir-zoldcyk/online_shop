
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/asset.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/admin">
                <img src="{{ asset('/assets/logo/IMG-20221030-WA0005.jpg') }}" alt="" style="width: 50px; height: 50px;" class="rounded me-2">
                Fauziah
            </a>
            <label for="" class="text-white">
                {{-- {{ Auth::user()->name }} --}}
            </label>
                <div class="dropdown">
                   <a href="#" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-circle-user text-white me-2" style="font-size: 30px"></i>
                    </a>
                <div class="dropdown-menu">
                    <li><a href="/profile" class="dropdown-item">Profile</a></li>
                    <li><a href="#" class="dropdown-item">Settings</a></li>
                   <li class="d-flex align-items-center ps-2"><i class="fa-solid fa-file-invoice"></i>
                        <a href="admin/invoice" class="dropdown-item">Invoice</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <a href="/admin/logout" class="dropdown-item">Logout</a>
                    </li>
                </div>
                <a href="#" data-bs-toggle="dropdown" >
                    <i class="fa-solid fa-bars text-white"></i>
                </a>
                <div class="dropdown-menu">
                     <li class="d-flex align-items-center ps-2"><i class="fa-solid fa-user"></i>
                        <a href="/data" class="dropdown-item">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2"><i class="fa-solid fa-house"></i>
                        <a href="/home" class="dropdown-item">Home</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2"><i class="fa-brands fa-product-hunt"></i>
                        <a href="/adpro" class="dropdown-item">Product</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2"><i class="fa-solid fa-layer-group"></i>
                        <a href="/adcate" class="dropdown-item">Category</a>
                        <li><hr class="dropdown-divider"></li>
                        <li class="d-flex align-items-center ps-2"><i class="fa-solid fa-user-group"></i>
                            <a href="/admem" class="dropdown-item">Member</a></li>
                    </li>
                </div>
            </div>
        </nav>
       <div class="container-fluid">
</div>
        @yield('content')
    </body>
    <footer style="background-color: #000000; color: #ffffff; padding: 40px 0; margin-top: 50px;" class="w-100">
      <div style="max-width: 1500px; margin: auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 40px; padding: 0 20px;">
        <div style="flex: 1 1 250px;">
          <img src="{{ asset('/assets/logo/IMG-20221030-WA0005.jpg') }}" alt="Fauziah" style="width: 180px; margin-bottom: 15px;">
          <p style="color: #d0d0f5;">Fauziah Toko Alat Tulis merupakan toko yang menyediakan berbagai perlengkapan alat tulis, kantor, dan sekolah dengan harga terjangkau dan kualitas terbaik. Cocok untuk pelajar, mahasiswa, hingga kebutuhan kantor harian.</p>
        </div>
        <div style="flex: 1 200px;">
          <h4 style="color: #ffffff; margin-bottom: 15px;">Kontak Kami</h4>
          <a href="https://www.google.com/maps/place/fauziah/@-7.3523823,108.1037948,20z/data=!4m6!3m5!1s0x2e6f55b783f7d381:0x6cc6a7fdbb9c3daf!8m2!3d-7.3528699!4d108.1035669!16s%2Fg%2F11nsg31x_7?entry=ttu&g_ep=EgoyMDI1MDYwNC4wIKXMDSoASAFQAw%3D%3D" style="color: #d0d0f5;">Jln.Cigalontang, RT.05/RW.02, Jayapura, Kec. Cigalontang, Kabupaten Tasikmalaya, Jawa Barat 46463</a>
          <a style="color: #d0d0f5;" href="https://www.instagram.com/fauziah?utm_source=ig_web_button_share_sheet&igsh=MWs2MnVjaWFvZmFucQ==">@fauziah</a>
          <p style="color: #d0d0f5;">Telp: <a style="color: #d0d0f5;" href="tel:085323723375">085323723375</a></p>
          <p style="color: #d0d0f5;">fauziah@gmail.com</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 40px; border-top: 1px solid #444; padding-top: 20px; color: #b0b0e0;">
        <p>© 2025 Fauziah. All rights reserved.</p>
      </div>
    </footer>
    </html>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
