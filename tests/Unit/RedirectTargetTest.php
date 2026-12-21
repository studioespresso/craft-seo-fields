<?php

namespace studioespresso\seofields\tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use studioespresso\seofields\Services\NotFoundService;
use studioespresso\seofields\Services\RedirectService;

class RedirectTargetTest extends TestCase
{
    /** @return array<string, array{string, string, string, ?string}> pattern, target, path, expected */
    public static function regexCases(): array
    {
        return [
            'capture into relative target' => ['^/blog/(.*)$', '/news/$1', '/blog/my-post', 'https://domain.com/news/my-post'],
            'capture into absolute target' => ['^/blog/(.*)$', 'https://other.com/$1', '/blog/my-post', 'https://other.com/my-post'],
            'two captures' => ['^/(\d{4})/(\d{2})/(.*)$', '/archive/$3?year=$1', '/2024/05/post', 'https://domain.com/archive/post?year=2024'],
            'case-insensitive' => ['^/Blog/(.*)$', '/news/$1', '/blog/post', 'https://domain.com/news/post'],
            'no match' => ['^/blog/(.*)$', '/news/$1', '/about', null],
            'invalid pattern' => ['^/blog/(', '/news', '/blog/', null],
            'unanchored keeps the rest of the path' => ['blog/(\d+)', 'news/$1', '/nl/blog/42/x', 'https://domain.com/nl/news/42/x'],
        ];
    }

    #[DataProvider('regexCases')]
    public function test_regex_target(string $pattern, string $target, string $path, ?string $expected): void
    {
        $this->assertSame($expected, NotFoundService::regexTarget($pattern, $target, $path, 'https://domain.com'.$path));
    }

    public function test_with_query(): void
    {
        $this->assertSame('/new', RedirectService::withQuery('/new', null));
        $this->assertSame('/new', RedirectService::withQuery('/new', ''));
        $this->assertSame('/new?page=2', RedirectService::withQuery('/new', 'page=2'));
        $this->assertSame('/new?a=1&page=2', RedirectService::withQuery('/new?a=1', 'page=2'));
    }
}
