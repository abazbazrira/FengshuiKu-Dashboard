<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

class TrustProxies extends Middleware
{
    /**
     * Trust all proxies (cocok untuk platform reverse proxy seperti Koyeb).
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';

    /**
     * Headers yang dipercaya dari proxy.
     */
    protected $headers =
    SymfonyRequest::HEADER_X_FORWARDED_FOR |
        SymfonyRequest::HEADER_X_FORWARDED_HOST |
        SymfonyRequest::HEADER_X_FORWARDED_PORT |
        SymfonyRequest::HEADER_X_FORWARDED_PROTO;
}
