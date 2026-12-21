<?php

namespace studioespresso\seofields\Http\Controllers;

use CraftCms\Cms\Http\RespondsWithFlash;
use CraftCms\Cms\Http\Responses\CpScreenResponse;
use CraftCms\Cms\Section\Data\Section;
use CraftCms\Cms\Support\Facades\Sections;
use CraftCms\Cms\Support\Facades\Sites;
use CraftCms\Cms\Support\Url;
use CraftCms\Cms\Ui\Controls\Table;
use CraftCms\Cms\Ui\Nodes\Field;
use CraftCms\Cms\Ui\Nodes\MarkdownContent;
use CraftCms\Cms\Ui\Ui;
use Illuminate\Http\Request;
use studioespresso\seofields\Http\Controllers\Concerns\SeoCpScreen;
use studioespresso\seofields\Services\DefaultsService;
use studioespresso\seofields\Services\SitemapService;
use Symfony\Component\HttpFoundation\Response;

use function CraftCms\Cms\t;

class SitemapController
{
    use RespondsWithFlash;
    use SeoCpScreen;

    public function __construct(
        private readonly DefaultsService $defaults,
        private readonly SitemapService $sitemap,
    ) {}

    private const CHANGEFREQ = ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'];

    public function edit(Request $request): CpScreenResponse
    {
        $site = $this->site($request);
        $settings = $this->defaults->getDataBySite($site)->getSitemap() ?? [];

        $changefreq = array_map(fn ($value) => ['label' => t($value, category: 'seo-fields'), 'value' => $value], self::CHANGEFREQ);
        $priority = array_map(fn ($value) => ['label' => match ($value) {
            '1.0' => t('1.0 (High)', category: 'seo-fields'),
            '0.5' => t('0.5 (Default)', category: 'seo-fields'),
            '0.0' => t('0.0 (Low)', category: 'seo-fields'),
            default => $value,
        }, 'value' => $value], array_map(fn ($i) => number_format($i / 10, 1), range(10, 0)));

        $nodes = [
            MarkdownContent::make('sitemap-intro', t('A sitemap tells search engines which pages on your site are important and when they were last updated. [View sitemap.xml]({url})', ['url' => Url::siteUrl('sitemap.xml', siteId: $site->id)], 'seo-fields')),
        ];

        $rows = [];
        foreach ($this->sectionsForSite($site->id) as $section) {
            $sectionSettings = $settings['entry'][$section->id] ?? [];
            $rows[$section->id] = [
                'name' => t($section->name, category: 'site'),
                'enabled' => ! empty($sectionSettings['enabled']),
                'changefreq' => $sectionSettings['changefreq'] ?? 'weekly',
                'priority' => $sectionSettings['priority'] ?? '0.5',
            ];
        }

        $nodes[] = Field::make(t('Sections', category: 'seo-fields'), Table::make('entry')
            ->keyed()
            ->columns([
                'name' => ['heading' => t('Section', category: 'seo-fields'), 'type' => 'heading'],
                'enabled' => ['heading' => t('Enabled', category: 'seo-fields'), 'type' => 'lightswitch', 'toggle' => ['changefreq', 'priority']],
                'changefreq' => ['heading' => t('Update frequency', category: 'seo-fields'), 'type' => 'select', 'options' => $changefreq],
                'priority' => ['heading' => t('Priority', category: 'seo-fields'), 'type' => 'select', 'options' => $priority],
            ]))
            ->instructions(t('Priority is relative to the other URLs on your site.', category: 'seo-fields'));
        $values = ['entry' => $rows];

        return $this->formScreen(t('Sitemap.xml', category: 'seo-fields'), $site, Ui::make($nodes), $values);
    }

    public function store(Request $request): Response
    {
        $values = $request->validate([
            'entry' => ['nullable', 'array'],
            'entry.*.enabled' => ['boolean'],
            'entry.*.changefreq' => ['in:'.implode(',', self::CHANGEFREQ)],
            'entry.*.priority' => ['numeric', 'between:0,1'],
        ]);

        $site = $this->site($request);
        $service = $this->defaults;
        $defaults = $service->getDataBySite($site);
        // The read-only section name column posts too, it isn't a setting
        $entries = array_map(fn (array $row) => array_diff_key($row, ['name' => true]), $values['entry'] ?? []);
        $defaults->setAttributes(['sitemap' => ['entry' => $entries]]);
        $service->saveDefaults($defaults, $site->id);
        $this->sitemap->clearCaches();

        return $this->asSuccess(t('Sitemap settings saved.', category: 'seo-fields'));
    }

    /** Serves `/sitemap.xml` */
    public function index(): Response
    {
        $sections = $this->sitemap->getSectionsToRender(Sites::getCurrentSite());
        abort_unless($sections, 404);

        return $this->xml($this->sitemap->getSitemapIndex($sections));
    }

    /** Serves `/sitemap_{siteId}_entry_{sectionId}_{handle}.xml` */
    public function detail(int $siteId, int $sectionId): Response
    {
        $xml = $this->sitemap->getSitemapData($siteId, $sectionId);
        abort_unless($xml, 404);

        return $this->xml($xml);
    }

    private function xml(string $xml): Response
    {
        return response($xml, 200, ['Content-Type' => 'text/xml; charset=utf-8']);
    }

    /** @return iterable<Section> */
    private function sectionsForSite(int $siteId): iterable
    {
        return Sections::getAllSections()->filter(fn ($section) => isset($section->getSiteSettings()[$siteId]));
    }
}
