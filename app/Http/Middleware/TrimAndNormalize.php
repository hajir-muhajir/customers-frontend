<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TrimAndNormalize
{
    public function handle(Request $request, Closure $next)
    {
        $data = $request->all();
        array_walk_recursive($data, function (&$v) {
            if (is_string($v)) { $v = trim(preg_replace('/\s+/', ' ', $v)); }
        });
        $request->merge($data);
        return $next($request);
    }
}
