<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Портал быстрого доступа BESK</title>
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="icon" href="{{ asset('img/logo_m.png') }}">


</head>

<body class="d-flex flex-column min-vh-100">
    <div class="container-fluid">
        <header
            class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-2 ">
            <div class="col-12 d-flex justify-content-center">
                <a href="{{route('Main.index')}}"
                    class="d-flex align-items-center justify-content-center col-md-3 mb-2 mb-md-0 text-dark text-decoration-none">
                    <img src="{{ asset('img/logo.png') }}" alt="" width="180" height="50">
                </a>
            </div>
            {{-- <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
            <li class="h3"><a href="#" class="nav-link px-4 link-secondary">Страница</a></li>
            <li class="h3"><a href="#" class="nav-link px-4 link-dark">Структура</a></li>
            <li class="h3"><a href="#" class="nav-link px-4 link-dark">Информция</a></li>
            <li class="h3"><a href="#" class="nav-link px-4 link-dark">About</a></li>
          </ul> --}}

            {{-- <div class="col-md-3 text-end">

            </div> --}}
        </header>
    </div>



    @yield('content')


    <div class="container-fluid mt-auto">

    
        <footer class="d-flex flex-wrap justify-content-between align-items-center py-1 my-2 border-top">
            <div class="col-md-4 d-flex  align-items-center"> <a href="/"
                    class="mb-3 me-2 mb-md-0 text-body-secondary text-decoration-none lh-1" aria-label="Bootstrap">   <img src="{{ asset('img/logo_m.png') }}" alt="" width="30" height="25"> </a> <span class="mb-3 mb-md-0 text-body-secondary">© 2025 Company, Inc</span> </div>
            <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
                <li class="ms-3"><a class="text-body-secondary" href="https://www.instagram.com/besk_energoservice/" aria-label="Instagram"><i class="fab fa-instagram text-fuchsia fa-2x"></i></a></li>

            </ul>
        </footer>
      
    </div>
  

    <!-- <script src="{{ asset('plugins/jquery/jquery.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}" crossorigin="anonymous"></script> -->

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>


</body>

</html>

