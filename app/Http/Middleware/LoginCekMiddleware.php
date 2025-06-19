<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\Route;

class LoginCekMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    protected $except = [
        '/tarik-master-barang',
        '/tarik-penjualan',
        '/tarik-penjualan-batal',
        '/tarik-penjualan-detail',
        '/inject-alias',
        '/repair-total-penjualan',
    ];
     
    public function handle(Request $request, Closure $next)
    {
        $path = $request->path();
        if($path == "tarik-penjualan"){
            
        }else if($path =="tarik-penjualan-batal"){
            
        }else if($path =="tarik-penjualan-detail"){
            
        }else if($path == "metode-pembayaran-sapta"){
            
        }else if($path == "inject-alias"){
            
        }else if($path == "repair-total-penjualan"){
            
        }else if($path == "tarik-master-barang"){
            
        }else{
            if (!Auth::check(['email' => $request->email, 'password' => $request->password])) {
                return redirect()->route('login');
            }
        }
        


        return $next($request);
    }
}