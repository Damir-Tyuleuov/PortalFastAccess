<?php

namespace App\Http\Controllers\Main\Mail;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function Index()
    {
        $Stat = Stat::find(1);
        $Stat->mail_kol = $Stat->mail_kol+1;
        $Stat->save();
        return redirect('http://10.250.160.5');
     
    }

}
