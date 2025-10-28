<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthenticateWithApiToken
{
  public function handle(Request $request, Closure $next)
  {
    $header = $request->header('Authorization') ?? $request->header('authorization');
    $token = null;

    if ($header && str_starts_with($header, 'Bearer ')) {
      $token = substr($header, 7);
    }

    if (! $token) {
      $token = $request->header('api_token') ?? $request->query('api_token');
    }

    if (! $token) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $user = User::where('api_token', $token)->first();

    if (! $user) {
      return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Attach user to the current request and the auth guard so
    // $request->user() and auth()->user() return the found user.
    $request->setUserResolver(fn() => $user);
    // Set the user on the default guard so Auth::user() returns the found user
    Auth::guard()->setUser($user);

    return $next($request);
  }
}
