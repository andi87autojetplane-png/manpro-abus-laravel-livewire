<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCompanyApproved
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->company_id && $user->company && $user->company->status !== 'approved') {
            return redirect()->route('company.pending');
        }

        return $next($request);
    }
}