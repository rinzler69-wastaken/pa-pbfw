<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Login Admin - Penggalangan Dana Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Panel Pengelolaan Kampanye & Donasi" name="description" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('admin-assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body id="body" class="auth-page" style="background-image: url('{{ asset('admin-assets/images/p-1.png') }}'); background-size: cover; background-position: center center;">
    <div class="container-md">
        <div class="row vh-100 d-flex justify-content-center">
            <div class="col-12 align-self-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 mx-auto">
                            <div class="card">
                                <div class="card-body p-0 auth-header-box">
                                    <div class="text-center p-3">
                                        <a href="{{ route('home') }}" class="logo logo-admin">
                                            <img src="{{ asset('admin-assets/images/logo-sm.png') }}" height="50" alt="logo" class="auth-logo">
                                        </a>
                                        <h4 class="mt-3 mb-1 fw-semibold text-white font-18">Panel Admin Galang Dana</h4>
                                        <p class="text-muted mb-0">Masuk untuk mengelola kampanye dan verifikasi donasi.</p>
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    @if($errors->any())
                                        <div class="alert alert-danger mt-3 mb-0 font-12">
                                            {{ $errors->first() }}
                                        </div>
                                    @endif

                                    <form class="my-4" action="{{ route('admin.login.post') }}" method="POST">
                                        @csrf
                                        <div class="form-group mb-2">
                                            <label class="form-label" for="email">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', 'admin@peduli.org') }}" placeholder="admin@peduli.org" required autofocus>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="form-label" for="password">Kata Sandi</label>
                                            <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan kata sandi" required>
                                        </div>

                                        <div class="form-group row mt-3">
                                            <div class="col-sm-6">
                                                <div class="form-check form-switch form-switch-success">
                                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group mb-0 row">
                                            <div class="col-12">
                                                <div class="d-grid mt-3">
                                                    <button class="btn btn-primary" type="submit">Masuk <i class="fas fa-sign-in-alt ms-1"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="text-center text-muted font-12">
                                        <a href="{{ route('home') }}" class="text-primary">Kembali ke Website Publik</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin-assets/js/app.js') }}"></script>
</body>
</html>
