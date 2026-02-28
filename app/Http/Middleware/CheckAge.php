<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // echo"welcome in middleware";
        // echo"<pre>";
        print_r($request->age);
        if($request->age<20){
            die('you can not access this page');
        }else{
            echo"you can access";
        }
        return $next($request);
    }
}
