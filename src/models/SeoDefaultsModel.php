<?php

namespace studioespresso\seofields\models;

use craft\base\Model;
use craft\helpers\Json;

class SeoDefaultsModel extends Model
{
    public $id;

    public $defaultSiteTitle;

    public $defaultMetaDescription;

    public $defaultImage;

    public $titleSeperator;

    public $siteId;

    public $enableRobots;

    public $robots;

    public $llms;

    public $schema;

    public $sitemap;

    public $organizationName;

    public $organizationLogo;

    public $sameAs;

    public $siteEntity;

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [
                [
                    'defaultSiteTitle',
                    'defaultMetaDescription',
                    'defaultImage',
                    'titleSeperator',
                    'siteId',
                    'enableRobots',
                    'robots',
                    'llms',
                    'schema',
                    'sitemap',
                    'id',
                    'organizationName',
                    'organizationLogo',
                    'sameAs',
                    'siteEntity',
                ],
                'safe',
            ],
        ];
    }

    public function getSchema()
    {
        return Json::decodeIfJson($this->schema);
    }
}
