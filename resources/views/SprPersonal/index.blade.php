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

    {{-- <script >
window.onload = function () {
    var search = document.getElementById("btnSearch");
   //var arrPersonal = php json_encode($personal);
   var arrPersonal = php json_encode($personal);;
   //arrPersonal = JSON.parse(arrPersonal);
    search.onclick= function () {

        alert(arrPersonal);

    //     for (let index = 0; index < arrPersonal['data'].length; index++) {

    //         alert(arrPersonal[index]['Id']);

    //    }
    }

}
</script> --}}


    <div class="container-fluid">
        <!-- <h2 class="text-center text-primary mb-1">Контактная информация сотрудников</h2> -->
        <div class="container-fluid">
            <form class="d-flex">
                <input id="search" name="search" class="form-control me-2" type="search" placeholder="Поиск"
                    aria-label="Search" value ="{{$search}}">
                <button id="btnSearch" class="btn btn-outline-info ml-3" type="submit">Поиск</button>
            </form>
        </div>
        <div class="bd-example">

            <table class="table table-bordered table-hover mt-2">
                <thead>
                    <tr class = "bg-info">
                        {{-- <th scope="col">#</th> --}}
                        <th scope="col">ФИО</th>
                        <th scope="col">Должность</th>
                        <th scope="col">Телефон</th>
                        <th scope="col">Сотовый</th>
                        <th scope="col">Подразделение</th>
                        <th scope="col">Служба</th>
                        <th scope="col">Расположение</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($personal as $pr)
                        @if ($pr->Fio != '' || $pr->Status != '')
                      
                       <tr>
                      
                             
                                {{-- <th scope="row">{{ $pr->id }}</th> --}}
                                <td>  <a href="{{route('Personal.show',$pr->id)}}" class="text-dark">  {{ $pr->Fio }}    </a></td>
                                <td><a href="{{route('Personal.show',$pr->id)}}" class="text-dark">{{ $pr->Status }}</a></td>
                                <td><a href="{{route('Personal.show',$pr->id)}}" class="text-dark">
                                    @if ($pr->VnutATS != '' && $pr->VnutATS != null)
                                        {{ $pr->VnutATS }}
                                    @endif

                                    @if ($pr->VneshATS != '' && $pr->VneshATS != null)
                                        ;</br> {{ $pr->VneshATS }};
                                    @endif

                                    @if ($pr->TelKaz != '' && $pr->TelKaz != null)
                                        </br> {{ $pr->TelKaz }}
                                    @endif
                                    </a>
                                </td>
                                <td><a href="{{route('Personal.show',$pr->id)}}" class="text-dark">{{ $pr->Sotka }}</a></td>
                                <td><a href="{{route('Personal.show',$pr->id)}}" class="text-dark">{{ $pr->GPS }}</a></td>
                                <td><a href="{{route('Personal.show',$pr->id)}}" class="text-dark">{{ $pr->metka }}</a></td>
                                <td><a href="{{route('Personal.show',$pr->id)}}" class="text-dark">{{ $pr->Region }}</a></td>
                             
                                
                            </tr>
                        
                        @endif
                    @endforeach

                </tbody>
            </table>
         
                <div class="d-flex">
                    
            {{ $personal->withquerystring()->links() }}
         
           <div>
            <a class="btn btn-outline-info" href="{{ route('Main.index') }}">Вернуться на главную страницу</a>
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
