<?php

namespace App\Http\Controllers\Main\GosZakup;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function Index()
    {
        $Stat = Stat::find(1);
        $Stat->goszakup_kol = $Stat->goszakup_kol+1;
        $Stat->save();
        return redirect('https://zakup.gov.kz/');
     
    }
     
}
