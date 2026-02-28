<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\Facades\DB;

class DatabaseController extends Controller

{
    function users(){

        echo"welcome in database";
        $users=DB::select('select * from users');
        return view('user',['user'=>$users]);
    }
}
