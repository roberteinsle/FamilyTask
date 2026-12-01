<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Behind Cloudflare the TCP peer is the proxy. Cloudflare sets CF-Connecting-IP
 * to the real visitor and overwrites any client-supplied value. Only trusted when
 * familytask.trust_cloudflare is on (origin reachable through Cloudflare only).
 */
class CloudflareRealIp
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('familytask.trust_cloudflare')) {
            $ip = $request->headers->get('CF-Connecting-IP');

            if (is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                $request->server->set('REMOTE_ADDR', $ip);
            }
        }

        return $next($request);
    }
}
