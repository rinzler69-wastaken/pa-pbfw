<!DOCTYPE html>
<html lang="id">
<head>
    @include('admin.layout.head')
</head>

<body id="body" class="dark-sidebar">
    @include('admin.layout.sidebar')

    @include('admin.layout.header')

    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                                    @yield('breadcrumb')
                                </ol>
                            </div>
                            <h4 class="page-title">@yield('page-title', 'Dashboard')</h4>
                        </div>
                    </div>
                </div>

                <!-- Main Content Yield -->
                @yield('content')

            </div>

            <!-- Footer -->
            <footer class="footer text-center text-sm-start">
                &copy; {{ date('Y') }} Project Akhir PBF - Sistem Penggalangan Dana Online.
                <span class="text-muted d-none d-sm-inline-block float-end">Admin Template: Unikit</span>
            </footer>
        </div>
    </div>

    @include('admin.layout.script')
    @yield('scripts')
</body>
</html>
