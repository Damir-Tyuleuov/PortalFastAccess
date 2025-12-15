<?php

namespace App\Http\Controllers\Personal;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use App\Models\Stat;
use Illuminate\Http\Request;

class ShowController extends Controller
{
  public function __invoke(Personal $personal)
  {
   // dd($personal);

   return view('SprPersonal.show',compact('personal'));
  }
}
