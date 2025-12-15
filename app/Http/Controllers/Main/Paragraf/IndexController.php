<?php

namespace App\Http\Controllers\Main\Paragraf;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function Index()
    {
        $Stat = Stat::find(1);
        $Stat->paragraf_kol = $Stat->paragraf_kol+1;
        $Stat->save();
        return redirect('https://prg.kz/');
     
    }
}
