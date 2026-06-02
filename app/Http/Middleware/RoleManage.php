<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleManage
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!auth()->check()){
            return redirect('/login');
        }

        if(auth()->user()->role !== 'admin'){
            return auth()->user()->role == 'admin' ? 
                redirect()->route('admin.index') :
                redirect()->route('customer.index');
        }

        return $next($request);
    }
}
