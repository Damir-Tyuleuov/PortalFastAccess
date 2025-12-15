<?php

namespace App\Http\Controllers\Main\Heals;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use App\Models\Log;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function Index()
    {
        $Stat = Stat::find(1);
        $Stat->heals_kol = $Stat->heals_kol+1;
        $Stat->save();
       
        return redirect('https://1330.kz/');
     
    }
}
