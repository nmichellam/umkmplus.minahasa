<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UmkmModel;
use Auth;

class HakAksesPenjualanPengguna
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // return $next($request);
        $umkm = UmkmModel::where('User_id', Auth::id())->first();

        if($umkm)
        {
            return $next($request);
        }
        return abort(401);
    }
}
