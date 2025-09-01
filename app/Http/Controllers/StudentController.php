<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Closure;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use App\Http\Requests\StudentRequest;
// use App\Rules\Uppercase;

class StudentController extends Controller
{
    public function showUsers(){

        $users = DB::table('students')->get();
        return view('allUsers',['data'=>$users]);
        // allUsers = view file name
    }

    public function singleUser(string $id){

        $users = DB::table('students')->where('id',$id)->get();
        return $users;
    }

    public function deleteUser(string $id){
        $users = DB::table('students')->where('id',$id)->delete();
    }

    // public function addUser(StudentRequest $req){

    public function addUser(Request $req){

       $validate = $req->validate([            
                // "username"=>['required',new Uppercase],
                "username"=>['required',
                function(string $attribute, mixed $value, Closure $fail){
                    if (strtoupper($value) !== $value) {
                        $fail('The :attribute must be in uppercase.');
                    }
                }],
                "useremail"=>'required|email',
                "userpassword"=>'required|alpha_num|min:6',
                "usercity"=>'required',
                "userage"=>'required|numeric|min:18'
        ]);     
        // return $req->all();

        // or
        
        // dd($validate);

        // or

        echo $validate[ 'username'];

        // or

        // return $req->only(['username','usercity']);

        // or

        // return $req->except(['username','usercity']);

        // or

        //  $req->validate([            
        //     "username"=>'required',
        //     "useremail"=>'required|email',
        //     "userpassword"=>'required|alpha_num|min:6',
        //     "usercity"=>'required',
        //     "userage"=>'required|numeric|min:18'
        // ],
        // [
        //     "username.required" => 'user name is required!',
        //     "useremail.required" => 'user email is required',
        //     "userpassword.required" => 'user password is required',
        //     "usercity.required" => 'user city is required',
        //     "userage.required" => 'user age is required',
        //     "userage.numeric" => 'user age must be numeric',
        //     "userage.min" => 'user age must be greater than 18',
        //     "useremail.email" => 'Enter the correct email address',
            
        // ]
    // );
        
    }

    public function updateUser(){
    }
}
