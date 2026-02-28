<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserForm extends Controller
{
    function addUser(Request $request){

        $request->validate([

            'username'=>'required',
            'email'=>'required',
            'mbno'=>'required',
            'skill'=>'required',
            'gender'=>'required',
            'city'=>'required'   
        ]);

        //  echo $request->username;
        //  echo" <br>";
        //  echo $request->email;
        //  echo" <br>";
        //  echo $request->mbno;
        //  echo" <br>";
        //  print_r($request->skill);
        //  echo" <br>";
        //  echo $request->gender;
        //  echo" <br>";
        //  echo $request->city;
        return $request;

    }
  
}
