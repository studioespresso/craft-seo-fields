<?php

namespace studioespresso\seofields\Twig;

use studioespresso\seofields\Services\RenderService;
use studioespresso\seofields\Services\SchemaService;
use studioespresso\seofields\Settings;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;
use Twig\TwigFunction;

/**
 * SeoFieldsExtension class.
 *
 * @author    Studio Espresso
 *
 * @since     1.0.0
 */
class SeoFieldsExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private readonly RenderService $render,
        private readonly Settings $settings,
    ) {}

    public function getFunctions()
    {
        return [
            new TwigFunction(
                'getSeoFields',
                [$this, 'getSeoFields'],
                ['needs_context' => true]
            ),
        ];
    }

    public function getGlobals(): array
    {
        return [
            // Not injected: SchemaService is request-scoped, this extension lives as long as the app
            'seoFields' => app(SchemaService::class),
        ];
    }

    // Functions
    // =========================================================================
    public function getSeoFields($context)
    {
        $data = $this->render->getSeoFromContent($context, $this->settings->fieldHandle);

        return $data;
    }
}
