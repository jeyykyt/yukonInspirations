<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CRMAuth
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->get('crm_authenticated')) {
            return $next($request);
        }

        if ($request->isMethod('post') && $request->is('crm-login')) {
            if ($request->input('password') === env('CRM_PASSWORD')) {
                $request->session()->put('crm_authenticated', true);
                return redirect()->intended(route('admin.blogs.index'));
            }
            return back()->withErrors(['password'=>'Invalid password']);
        }

        return response()->view('crm.login');
    }
}
