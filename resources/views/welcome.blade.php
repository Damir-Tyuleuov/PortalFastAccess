@extends('layouts.app')

@section('content')
    <div class="container-fluid">
    <h1 class="text-center h1" style="color:rgb(176, 33, 51);">Портал быстрого доступа</h1>
  <!-- --//<script>
   // let client = window.navigator;
    //console.log(client);
  //alert(client);
 // </script> -->
    <div class="row">
      
                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>1</h3>

                            <p>Персонал</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users fa-3x"></i>
                        </div>
                        <a href="{{ route('Personal.index') }}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                
                <!-- ./col -->
                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3>2</h3>
                            <p>Документооборот</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <a target="_blank" href="{{route('Doc.index') }}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>3</h3>
                            <p>Гос. закупки</p>
                        </div>
                        <div class="icon">
                        <i class="fas fa-handshake"></i>
                        </div>
                        <a target="_blank" href="{{route('Zakup.index')}}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

              
                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>4</h3>

                            <p>Здоровье</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <a target="_blank" href="{{route('Heals.index') }}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                 <!-- <div class="col-lg-3 col-6">
                   
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>4</h3>

                            <p>Журнал служб</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-bars"></i>
                        </div>
                        <span class="small-box-footer">Подробнее
                            <i
                                class="fas fa-arrow-circle-down" type="button" id="dropdownMenuButton"
                                        data-toggle="dropdown"></i>   <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                          href="{{ route('Audit.index') }}">Аудит заявок</a>
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="#">1</a>
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="#">2</a> -->
                                    <!-- </div>
                            </span>
                                          
                    </div>
                </div>  --> 

                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-lightblue">
                        <div class="inner">
                            <h3>5</h3>

                            <p>Параграф</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-feather"></i>
                        </div>
                        <a target="_blank" href="{{route('Paragraf.index') }}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-orange">
                        <div class="inner">
                            <h3>6</h3>

                            <p>Почта</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <a target="_blank" href="{{route('Mail.index') }}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>7</h3>

                            <p>Банкинг</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <span class="small-box-footer">Подробнее
                            <i
                                class="fas fa-arrow-circle-down" type="button" id="dropdownMenuButton"
                                        data-toggle="dropdown"></i>   
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="https://halykbank.kz/ru">Halyk Bank</a>
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="https://kaspi.kz/">Kaspi Bank</a>
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="https://eubank.kz/">Eurasian Bank</a>
                                    </div>
                            </span>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                    <!-- small box -->
                    <div class="small-box bg-gray">
                        <div class="inner">
                            <h3>8</h3>

                            <p>Egov</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <a target="_blank" href="{{route('Egov.index') }}" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- <div class="col-lg-3 col-6">
                    small box
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>9</h3>

                            <p>ИСМ</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <a target="_blank" href="///srv-data057624/ИСМ" class="small-box-footer">Подробнее<i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div> -->
     
 
        <!-- <div class="row">
            <div class="col-12 d-flex align-items-center justify-content-center">
                <div>
                    <table class="table table-bordered">
                        <tr class="text-center">
                            <td><a class="lead text-dark" style="   text-decoration: none;"
                                    href="{{ route('Personal.index') }}"> <i
                                        class="fas fa-users fa-3x text-primary col-12"></i>Персонал</a></td>
                            <td><a target="_blank" class="lead text-dark" style="   text-decoration: none;"
                                    href="http://10.250.160.6/"><i
                                        class="fas fa-file-invoice fa-3x text-warning col-12"></i>Документооборот</a>
                            </td>
                            <td><a class="lead text-dark" style="   text-decoration: none;" href="#"><i
                                        class="fas fa-money-bill-wave fa-3x text-success col-12"></i>Гос.закупки</a>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-bars fa-3x text-danger col-12"></i>
                                    </button>
                                    <p class="lead text-dark">Журналы служб</p>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                          href="{{ route('Audit.index') }}">Аудит заявок</a>
                                      
                                    </div>
                                </div>

                                    </td>
                        </tr>
                        <tr class="text-center">
                            <td><a target="_blank" class="lead text-dark" style="   text-decoration: none;"
                                    href="https://prg.kz/"><i
                                        class="fas fa-feather fa-3x text-secondary col-12"></i>Параграф</a></td>
                            <td><a target="_blank" class="lead text-dark" style="   text-decoration: none;"
                                    href="http://10.250.160.5"><i
                                        class="fas fa-envelope fa-3x text-info col-12"></i>Почта</a></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-wallet fa-3x text-primary col-12"></i>
                                    </button>
                                    <p class="lead text-dark">Банкинг</p>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="https://halykbank.kz/ru">Halyk Bank</a>
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="https://kaspi.kz/">Kaspi Bank</a>
                                        <a class="dropdown-item lead text-dark" style="text-decoration: none;"
                                            target="_blank" href="https://eubank.kz/">Eurasian Bank</a>
                                    </div>
                                </div>

                            </td>
                            <td><a class="lead text-dark" style="text-decoration: none;" target="_blank"
                                    href="https://egov.kz/cms/ru"><i
                                        class="fas fa-landmark fa-3x text-success  col-12"></i>Egov</a>
                            </td>
                        </tr>

                    </table>
                </div>

            </div>
        </div> -->
        
        </div>
    </div>
@endsection
