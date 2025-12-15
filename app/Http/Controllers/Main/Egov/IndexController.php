<?php

namespace App\Http\Controllers\Main\Egov;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function Index()
    {
        $Stat = Stat::find(1);
        $Stat->egov_kol = $Stat->egov_kol+1;
        $Stat->save();
        return redirect('https://egov.kz/cms/ru');
     
    }
}

