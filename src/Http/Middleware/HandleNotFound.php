<?php

namespace studioespresso\seofields\Http\Middleware;

use Closure;
use CraftCms\Cms\Support\Facades\Sites;
use Illuminate\Http\Request;
use studioespresso\seofields\Services\NotFoundService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Logs site 404s and swaps them for a redirect when one matches.
 *
 * Craft 6 returns unmatched site URLs as plain 404 responses rather than exceptions, so this wraps the site routes.
 */
class HandleNotFound
{
    public function __construct(
        private readonly NotFoundService $notFound,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $response->getStatusCode() !== 404
            || ! $request->isSiteRequest()
            || $request->isPreview()
            || str_starts_with($request->path(), 'cpresources')
        ) {
            return $response;
        }

        return $this->notFound->handleNotFound($request, Sites::getCurrentSite()) ?? $response;
    }
}
