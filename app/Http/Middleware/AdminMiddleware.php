<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check()&&Auth::user()->isAdmin){
            return $next($request);        
        }
        return redirect('/')->with('error', 'Akses ditolah. Hanya admin yang bisa mengakses halaman tersebut.');
    }
}
