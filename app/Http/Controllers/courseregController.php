<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\course_reg;
use App\Models\student;
use App\Models\course_master;


class courseregController extends Controller
{
    public function getStudentName($roll){
        $student=student::where('roll',$roll)->first();
        if($student){
            return response()->json([
                'name'=> $student->name
                
            ]);
        }
        return response()->json([
            'name' => null
        ]);
    }

    public function save(Request $request){
        $roll=$request->post('roll');
        $name=$request->post('name');
        $course_name=$request->post('course_name');
        $rate=$request->post('rate');
        $sessions=$request->post('sessions');
        $totalrate=$request->post('totalrate');
        course_reg::create(['roll'=>$roll,'name'=>$name,'course_name'=>$course_name,'rate'=>$rate,'total_session'=>$sessions,'total_amount'=>$totalrate]);
         return redirect()->back()->with('success', 'course registered successfully!');

    }
    public function getcoursename(){
       $courses=course_master::all();
       return view('courseRegister',compact('courses'));
    }

    // public function getrate($name){
    //     $course=course_master::where('name',$name)->first();
    //     if($course){
    //         return response()->json([
    //             'rate'=> $courses->rate
    //         ]);
    //     }
    //      return response()->json([
    //         'rate' => null
    //     ]);

    // }
}
