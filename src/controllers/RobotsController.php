<?php

namespace studioespresso\seofields\controllers;

use Craft;
use craft\helpers\Cp;
use craft\helpers\Template;
use craft\models\Site;
use craft\web\Controller;
use studioespresso\seofields\SeoFields;

class RobotsController extends Controller
{
    protected array|bool|int $allowAnonymous = ['render'];

    public Site|null $site = null;

    public function init(): void
    {
        if (Craft::$app->getRequest()->getQueryParam('site')) {
            $this->site = Craft::$app->getSites()->getSiteByHandle(Craft::$app->getRequest()->getQueryParam('site'));
        } else {
            $this->site = Craft::$app->getSites()->getPrimarySite();
        }
        parent::init();
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // robots.txt itself is public, everything else is for the control panel only
        if ($action->id !== 'render') {
            $this->requireCpRequest();
            $this->requirePermission('seo-fields:robots');
        }

        return true;
    }

    public function actionIndex()
    {
        $settings = SeoFields::$plugin->getSettings();
        if (!$settings->robotsPerSite) {
            $this->site = Craft::$app->getSites()->getPrimarySite();
        }
        $data = SeoFields::$plugin->defaultsService->getDataBySiteHandle($this->site->handle);

        $sites = Craft::$app->getSites()->getEditableSites();

        $crumbs = ['label' => $this->site->name, ];
        if (Craft::$app->getIsMultiSite() && $settings->robotsPerSite) {
            $crumbs['menu'] = [
                'label' => Craft::t('site', 'Select site'),
                'items' => Cp::siteMenuItems($sites, $this->site),
            ];
        }

        return $this->asCpScreen()
            ->selectedSubnavItem('robots')

            ->title(Craft::t('seo-fields', 'Robots.txt'))
            ->crumbs([$crumbs])
            ->action('seo-fields/robots/save')
            ->redirectUrl('seo-fields/robots?site=' . $this->site->handle)
            ->addAltAction(Craft::t('seo-fields', 'Save'), [
                'shortcut' => true,
                'retainScroll' => true,
                'redirect' => 'seo-fields/robots?site=' . $this->site->handle,
            ])
            ->contentTemplate('seo-fields/_robots/_content', [
                'data' => $data,
                'site' => $this->site,
                'robotsPerSite' => $settings->robotsPerSite,
            ]);
    }

    public function actionSave()
    {
        $this->requirePostRequest();

        $data = [];
        $data['siteId'] = Craft::$app->getRequest()->getBodyParam('siteId', Craft::$app->getSites()->getPrimarySite()->id);
        $data['enableRobots'] = Craft::$app->getRequest()->getBodyParam('enableRobots');
        $data['robots'] = Craft::$app->getRequest()->getBodyParam('robots');
        // Always start from the site we're saving to, so other sites' settings can't end up in it
        $model = SeoFields::$plugin->defaultsService->getDataBySiteId($data['siteId']);
        $model->setAttributes($data);
        SeoFields::$plugin->defaultsService->saveDefaults($model, $data['siteId']);

        return $this->asSuccess(Craft::t('seo-fields', 'Robots.txt saved.'));
    }

    public function actionRender(): \yii\web\Response|null
    {
        if (SeoFields::$plugin->getSettings()->robotsPerSite) {
            $robots = SeoFields::$plugin->defaultsService->getRobotsForSite(Craft::$app->getSites()->getCurrentSite());
        } else {
            $robots = SeoFields::$plugin->defaultsService->getRobotsForSite(Craft::$app->getSites()->getPrimarySite());
        }
        try {
            $string = Craft::$app->getView()->renderString(Template::raw($robots->robots));
            $headers = Craft::$app->response->headers;
            $headers->add('Content-Type', 'text/plain; charset=utf-8');
            return $this->asRaw($string);
        } catch (\Exception $e) {
        }
        return null;
    }
}
