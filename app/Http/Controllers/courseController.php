<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\course_master;

class courseController extends Controller
{
    public function index(){
        $data=course_master::get();
        return view('courseMaster',compact('data'));
        

    }

    public function save(Request $request){
        $name=$request->post('name');
        $rate=$request->post('rate');
         course_master::create(['name'=>$name,'rate'=>$rate]);
         return redirect()->back()->with('success', 'Course saved successfully!');
    }
}
