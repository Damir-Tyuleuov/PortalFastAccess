<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use App\Models\Stat;
use Illuminate\Http\Request;

class IndexController extends Controller
{
  public function __invoke(Request $request)
  {
     $Stat = Stat::find(1);
     $Stat->personal_kol = $Stat->personal_kol+1;
     $Stat->save();
  
     $personal = Personal::get();
     $search =$request['search'];
     //dd($personal);
     $personal = Personal::where("Fio","like", "%{$request['search']}%")->
     orWhere('Status',"like", "%{$request['search']}%")->
     orWhere('VnutATS',"like", "%{$request['search']}%")->
     orWhere('GPS',"like", "%{$request['search']}%")->
     orWhere('metka',"like", "%{$request['search']}%")->
     orderby('num','asc')->paginate(7);
     //dd($personal[1]);

   return view('SprPersonal.index',compact('personal','search'));
  }
}
