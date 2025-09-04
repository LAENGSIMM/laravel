<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    public function getStudent(){
        // select * from tbuser orderby id desc
        $students=Student::query()->orderBy('id','DESC')->get();
        return view('listStudent',compact('students'));
    }
    public function register(){
        return view('student');
    }
    public function registerSubmit(Request $request){
        $input=$request->validate([
            'name'=>'required|string|min:5',
            'email'=>'required|email',
            'dob'=>'required',
            'address'=>'required',
            'major'=>'required'
        ]);
        $insert=Student::create($input); //insert into tbstudent
        if($insert){
            return redirect('/');
        }
    }
}
