<?php

namespace App\Http\Controllers\Audit;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IndexController extends Controller
{
    public function index(Request $request)
    {
     
        //dd("123");
     //dd($request);
      if (isset($request['BeginDate']))
      {
        $audit = Audit::where('BeginData','>=',$request['BeginDate'])->where('BeginData','<=',$request['EndDate'])->orderby('BeginData','DESC')->get();
      }
      else
      { $currentDateTime = Carbon::now();
        //dd($currentDateTime->month);
       // $audit = Audit::whereYear('BeginData',$currentDateTime->year)->whereMonth('BeginData',$currentDateTime->month)->get();
       $audit = Audit::whereYear('BeginData',$currentDateTime->year)->whereMonth('BeginData',$currentDateTime->month)->whereDay('BeginData','>',$currentDateTime->day-7)->orderby('BeginData','DESC')->get();
      }
      //dd($audit);
      //$audit->BeginData->format('d F,Y год. Время: H:i');
     return view('Audit.index',compact('audit'));
    }
}
