<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use App\Models\Log;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function Index()
    {
  
        $Stat = Stat::find(1);
        $Stat->main_kol = $Stat->main_kol+1;
        $Stat->save();

        $client = [];
        $client['action'] = "Вход на портал";
        $client['os'] = $_SERVER['HTTP_USER_AGENT'];
        $client['ip'] =   $_SERVER['REMOTE_ADDR'];
        Log::create($client);

        return view('welcome');
    }
     
}
