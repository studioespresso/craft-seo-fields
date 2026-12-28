<?php

namespace studioespresso\seofields\controllers;

use Craft;
use craft\helpers\Cp;
use craft\helpers\Json;
use craft\web\Controller;
use studioespresso\seofields\models\SeoDefaultsModel;
use studioespresso\seofields\SeoFields;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LlmsController extends Controller
{
    /**
     * The text is stored in the `defaultMeta` JSON, a TEXT column that holds 64KB on MySQL.
     * This leaves some room for the other values in there.
     */
    private const MAX_LENGTH = 60000;

    protected array|bool|int $allowAnonymous = ['render'];

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // llms.txt itself is public, everything else is for the control panel only
        if ($action->id !== 'render') {
            $this->requireCpRequest();
            $this->requirePermission('seo-fields:llms');
        }

        return true;
    }

    public function actionIndex(?SeoDefaultsModel $defaults = null): Response
    {
        $site = Cp::requestedSite();
        if (!$site) {
            throw new ForbiddenHttpException('User not permitted to edit any sites');
        }

        $siteCrumb = ['label' => $site->name];
        if (Craft::$app->getIsMultiSite()) {
            $siteCrumb['menu'] = [
                'label' => Craft::t('site', 'Select site'),
                'items' => Cp::siteMenuItems(Craft::$app->getSites()->getEditableSites(), $site),
            ];
        }

        return $this->asCpScreen()
            ->title(Craft::t('seo-fields', 'llms.txt'))
            ->selectedSubnavItem('llms')
            ->crumbs([$siteCrumb])
            ->action('seo-fields/llms/save')
            ->redirectUrl('seo-fields/llms?site=' . $site->handle)
            ->addAltAction(Craft::t('seo-fields', 'Save'), [
                'shortcut' => true,
                'retainScroll' => true,
                'redirect' => 'seo-fields/llms?site=' . $site->handle,
            ])
            ->contentTemplate('seo-fields/_llms/_content', [
                // $defaults is set when saving failed, so the submitted text isn't lost
                'llms' => ($defaults ?? SeoFields::$plugin->defaultsService->getDataBySite($site))->llms,
                'site' => $site,
            ]);
    }

    public function actionSave(): ?Response
    {
        $this->requirePostRequest();

        $request = Craft::$app->getRequest();
        $siteId = (int)$request->getRequiredBodyParam('siteId');
        if (!in_array($siteId, Craft::$app->getSites()->getEditableSiteIds())) {
            throw new ForbiddenHttpException('User not permitted to edit this site');
        }

        $llms = trim((string)$request->getBodyParam('llms'));
        $model = SeoFields::$plugin->defaultsService->getDataBySiteId($siteId);
        $model->setAttributes(['llms' => $llms, 'siteId' => $siteId]);

        if (strlen(Json::encode($llms)) > self::MAX_LENGTH) {
            return $this->asFailure(Craft::t('seo-fields', 'The llms.txt content is too long.'), routeParams: ['defaults' => $model]);
        }

        if (!SeoFields::$plugin->defaultsService->saveDefaults($model, $siteId)) {
            return $this->asFailure(Craft::t('seo-fields', 'Couldn’t save llms.txt.'), routeParams: ['defaults' => $model]);
        }

        return $this->asSuccess(Craft::t('seo-fields', 'llms.txt saved.'));
    }

    public function actionRender(): Response
    {
        $llms = SeoFields::$plugin->defaultsService->getDataBySite(Craft::$app->getSites()->getCurrentSite())->llms;
        if (!$llms) {
            throw new NotFoundHttpException();
        }

        // Served as is, this should never be rendered as Twig
        $this->response->getHeaders()->set('Content-Type', 'text/plain; charset=utf-8');
        return $this->asRaw($llms);
    }
}
