<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\student;

class studentController extends Controller
{

    public function index(){
        $data=student::get();
        return view('register',compact('data'));
        

    }
    public function save(Request $request){
        $roll=$request->post('roll');
        $name=$request->post('name');
        $email=$request->post('email');
        $password=$request->post('password');
        $gender=$request->post('gender');
        student::create(['roll'=>$roll,'name'=>$name,'email'=>$email,'password'=>$password,'gender'=>$gender]);
         return redirect()->back()->with('success', 'Contact saved successfully!');
    }
}
