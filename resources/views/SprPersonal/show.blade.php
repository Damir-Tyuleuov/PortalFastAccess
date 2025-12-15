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

<body>
    <div class="container-fluid">
        <header
            class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-2">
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


    <div class="container-fluid">
        <h3 class="text-center text-info mb-1">{{ $personal->Fio }}</h3>
       

        <div class="bd-example">

             <div class ="d-flex justify-content-center">
                      <div class="col-10">
                        <div class="card">
  <div class="card-header text-center bg-info text-lg">
  {{ $personal->GPS }}
  </div>
  <div class="card-body text-info">
  <h4 class="text-center  mb-1">Контактная информация</h4>
    <p class = "text-lg">Служба: {{ $personal->metka }}</p>
    <p class = "text-lg">Должность: {{ $personal->Status }}</p>
    <p class = "text-lg">Внутренний номер АТС: {{ $personal->VnutATS }}</p>
    <p class = "text-lg">Внешний номер АТС: {{ $personal->VneshATS }}</p>
    <p class = "text-lg">Номер телеком.: {{ $personal->TelKaz}}</p>
    <p class = "text-lg">Сотовый телефон: {{ $personal->Sotka }}</p>
    <p class = "text-lg">Адрес: {{ $personal->Region }}</p>
  </div>
  <a class="btn btn-outline-info col-2" href="javascript:history.back()">Назад</a>
</div>


</div>

</div>
            
        </div>
    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}" crossorigin="anonymous"></script>


</body>

</html>

</body>

</html>
