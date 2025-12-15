<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Аудит заявок</title>
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="icon" href="{{ asset('img/logo_m.png') }}">

</head>

<body>
    <div class="container-fluid">
        <header
            class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-2 border-bottom border-secondary">
            <div class="col-12 d-flex justify-content-center">
                <a href="/"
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
        <h2 class="text-center text-primary mb-1">Аудит заявок</h2>
        <div class="container-fluid">
            {{-- <form class="d-flex">
          <input  id="search" name="search" class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button id="btnSearch" class="btn btn-outline-primary" type="submit">Search</button>
        </form> --}}
        </div>
        <div class="bd-example">


            <form  action="">
                <div class="row">
                    <div class="col-12 d-flex justify-content-center align-items-center">
                        <div class="col-2">
                            <input id="BeginDate" name="BeginDate" class="form-control" type="date">
                        </div>
                        <div class="col-2">
                            <input id="EndDate" name="EndDate" class="form-control m-2" type="date">
                        </div>
                        <div class="col-2">
                            <input class="btn btn-primary m-3" type="submit" value="Применить">
                        </div>
                    </div>
                     
                </div>
                </form>
          


            <script>
                var bdt = document.getElementById("BeginDate");
                var edt = document.getElementById("EndDate");
                var TodayDate = new Date();
                var PastDate = new Date();
                PastDate.setMonth(PastDate.getMonth() - 1);

                function GetFormatDate(date) {
                    var yaer = date.getFullYear().toString();
                    var month = (date.getMonth() + 1).toString().padStart(2, '0');
                    var day = date.getDate().toString().padStart(2, '0');
                    var DateFormat = yaer + '-' + month + '-' + day;
                    return DateFormat;
                }

                function dataChange() {
                    var dt1 = new Date(bdt.value);
                    var dt2 = new Date(edt.value);

                    if (dt1 > dt2) {
                        bdt.value = GetFormatDate(PastDate);
                        edt.value = GetFormatDate(TodayDate);
                        alert('Временной диапозон некоретный, всё сброшенно по умолчанию')
                    }


                }

                bdt.value = GetFormatDate(PastDate);
                edt.value = GetFormatDate(TodayDate);

                bdt.addEventListener('change', function(event) {

                    dataChange();

                });

                edt.addEventListener('change', function(event) {

                    dataChange();

                });
            </script>

            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">

                        <th scope="col">РЭС</th>
                        <th scope="col">Действие</th>
                        <th scope="col">Время подачи</th>
                        <th scope="col">ТП</th>
                        <th scope="col">Лицевой счёт</th>
                        <th scope="col">Время отработки</th>
                        <th scope="col">Статус исполнителя</th>
                        <th scope="col">Автор заявки</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($audit as $pr)
                        <tr class="text-center">

                            {{-- <th scope="row">{{ $pr->Num }}</th> --}}
                            <td>{{ $pr->Expr1 }}</td>
                            <td>{{ $pr->Expr4 }}</td>
                            <td>
                                <?= date('Y.m.d', strtotime($pr->BeginData)) ?><br><?= date('H:i', strtotime($pr->BeginData)) ?>
                            </td>
                            <td>{{ $pr->TP }}</td>
                            <td>{{ $pr->Lnumber }}</td>


                            @if ($pr->Expr6 == 'На исполнение')
                            <td>
                                
                            </td>
                                @else
                                <td>
                                <?= date('Y.m.d', strtotime($pr->EndData)) ?><br><?= date('H:i', strtotime($pr->EndData)) ?>
                            </td>
                            @endif
                          
                            @if ($pr->Expr6 == 'Выполнено')
                                <td class="bg-success text-white">{{ $pr->Expr6 }}<br> ({{ $pr->Expr3 }}) </td>
                            @endif

                            @if ($pr->Expr6 == 'Невыполнимо')
                                <td class="bg-danger text-white">{{ $pr->Expr6 }}<br> ({{ $pr->Expr3 }}) </td>
                            @endif

                            @if ($pr->Expr6 == 'На исполнение')
                                <td class="bg-warning text-black">{{$pr->Expr6 }} </td>
                            @endif
                           


                            <td>{{ $pr->Name }}</td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
            {{-- {{ $personal->withquerystring()->links() }} --}}
            <a class="btn btn-outline-primary" href="{{ route('Main.index') }}">Вернуться на главную страницу</a>
        </div>
    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}" crossorigin="anonymous"></script>


</body>

</html>

</body>

</html>
