<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AutoPortLogin
{
    public function handle(Request $request, Closure $next)
    {
        $port = (int) $request->getPort();
        $portRoleMap = [
            6001 => 'super@nexus.edu',
            6002 => 'general@nexus.edu',
            6003 => 'director@nexus.edu',
            6004 => 'teacher@nexus.edu',
            6005 => 'parent@nexus.edu',
            6006 => 'student@nexus.edu',
        ];

        if (isset($portRoleMap[$port])) {
            $email = $portRoleMap[$port];
            $webAuth = Auth::guard('web');
            if (!$webAuth->check() || !$webAuth->user() || $webAuth->user()->email !== $email) {
                $user = User::where('email', $email)->first();
                if ($user) {
                    $webAuth->login($user);
                }
            }
        }

        return $next($request);
    }
}
