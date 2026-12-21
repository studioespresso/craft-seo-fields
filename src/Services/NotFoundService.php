<?php

namespace studioespresso\seofields\Services;

use CraftCms\Cms\Site\Data\Site;
use Illuminate\Container\Attributes\Scoped;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use studioespresso\seofields\Models\NotFoundRecord;
use studioespresso\seofields\Models\RedirectRecord;
use studioespresso\seofields\Settings;
use Throwable;

/**
 * @author    Studio Espresso
 *
 * @since     1.0.0
 */
#[Scoped]
class NotFoundService
{
    public function __construct(
        private readonly RedirectService $redirects,
        private readonly Settings $settings,
    ) {}

    /**
     * Logs a site 404 and returns a redirect response when a redirect matches it.
     */
    public function handleNotFound(Request $request, Site $site): ?RedirectResponse
    {
        try {
            $fullUrl = urldecode($request->fullUrl());
            $urlPath = urldecode($request->getRequestUri());

            $notFound = NotFoundRecord::query()
                ->where('siteId', $site->id)
                ->where('fullUrl', $fullUrl)
                ->where('urlPath', $urlPath)
                ->first();

            if ($notFound) {
                $notFound->counter = ($notFound->counter ?? 0) + 1;
            } else {
                $notFound = new NotFoundRecord([
                    'siteId' => $site->id,
                    'fullUrl' => $fullUrl,
                    'urlPath' => $urlPath,
                    'urlParams' => $request->getQueryString(),
                    'referrer' => $request->headers->get('referer'),
                    'handled' => false,
                    'counter' => 1,
                ]);
            }
            $notFound->dateLastHit = now();

            [$redirect, $url] = $this->getMatchingRedirect($notFound) ?? [null, null];
            if ($redirect) {
                $notFound->redirect = $redirect->id;
                $notFound->handled = true;
            }
            $notFound->save();

            $this->cleanup();

            return $redirect
                ? $this->redirects->redirectResponse($redirect, $request, $url)
                : null;
        } catch (Throwable $e) {
            Log::error($e->getMessage(), ['exception' => $e]);

            return null;
        }
    }

    public function markAsHandled(int $id): void
    {
        NotFoundRecord::query()->whereKey($id)->update(['handled' => true]);
    }

    /**
     * @return array{0: RedirectRecord, 1: string|null}|null The redirect and, for regex matches, the resolved target URL
     */
    private function getMatchingRedirect(NotFoundRecord $notFound): ?array
    {
        $candidates = [
            'path' => $notFound->urlPath,
            'pathWithoutParams' => parse_url($notFound->urlPath, PHP_URL_PATH),
            'url' => $notFound->fullUrl,
        ];

        foreach ($candidates as $sourceMatch => $pattern) {
            $redirect = $this->redirectsForSite($notFound->siteId)
                ->where('sourceMatch', $sourceMatch)
                ->where('pattern', $pattern)
                ->first();

            if ($redirect) {
                return [$redirect, null];
            }
        }

        // Regex redirects are matched in PHP
        $regexRedirects = $this->redirectsForSite($notFound->siteId)->where('matchType', 'regexMatch')->get();
        foreach ($regexRedirects as $redirect) {
            $url = self::regexTarget($redirect->pattern, $redirect->redirect, $notFound->urlPath, $notFound->fullUrl);
            if ($url !== null) {
                return [$redirect, $url];
            }
        }

        return null;
    }

    /**
     * The target of a regex redirect, with `$1`, `$2`… replaced by the captured groups, or null when the path doesn't match.
     *
     * The pattern is always applied to the path, so `^` anchors work; relative targets get the 404's scheme and host.
     */
    public static function regexTarget(string $pattern, string $target, string $path, string $fullUrl): ?string
    {
        $pattern = '`'.$pattern.'`i';
        if (! @preg_match($pattern, $path)) {
            return null;
        }

        $url = preg_replace($pattern, $target, $path);
        if (str_contains($target, 'http')) {
            return $url;
        }

        $parts = parse_url($fullUrl);
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return "{$parts['scheme']}://{$parts['host']}$port$url";
    }

    /** Redirects that apply to the site, including the ones for all sites */
    private function redirectsForSite(int $siteId)
    {
        return RedirectRecord::query()->where(fn ($query) => $query->where('siteId', $siteId)->orWhereNull('siteId'));
    }

    /** Keeps the 404 log under the `notFoundLimit` setting, dropping the oldest rows */
    public function cleanup(): void
    {
        $max = $this->settings->notFoundLimit;
        if ($max === null) {
            return;
        }

        $excess = NotFoundRecord::query()->count() - $max;
        if ($excess > 0) {
            NotFoundRecord::query()->orderBy('dateLastHit')->limit($excess)->delete();
        }
    }
}
