<?php

namespace studioespresso\seofields\controllers;

use Craft;
use craft\helpers\DateTimeHelper;
use craft\helpers\Db;
use craft\helpers\UrlHelper;
use craft\i18n\Locale;
use craft\web\Controller;
use studioespresso\seofields\records\NotFoundRecord;
use studioespresso\seofields\records\RedirectRecord;

class CpApiController extends Controller
{
    public const NOT_FOUND_BASE = "seo-fields/cp-api/not-found";
    public const REDIRECT_BASE = "seo-fields/cp-api/redirect";

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $this->requireCpRequest();

        return true;
    }

    public function actionNotFound()
    {
        $this->requirePermission('seo-fields:notfound');

        $ref = parse_url(Craft::$app->getRequest()->getReferrer());
        $refParams = [];
        if (isset($ref['query'])) {
            parse_str($ref['query'], $refParams);
        }

        $view = $refParams['display'] ?? 'all';
        $search = $this->request->getQueryParam('search');

        $page = max(1, (int)$this->request->getQueryParam('page', 1));

        $limit = 20;
        $offset = ($page - 1) * $limit;

        $query = NotFoundRecord::find();
        $query->limit($limit);
        $query->offset($offset);

        $site = $this->request->getQueryParam('site');
        if ($site) {
            $site = Craft::$app->getSites()->getSiteByHandle($site);
            $query->orWhere(Db::parseParam('siteId', $site->id));
        }

        if ($search) {
            $query->andWhere([
                'or',
                ['like', 'urlPath', $search],
                ['like', 'fullUrl', $search],
            ]);
        }

        if ($view && $view != 'all') {
            if ($view === 'handled') {
                $query->andWhere(Db::parseParam('handled', 1));
            } elseif ($view === 'unhandled') {
                $query->andWhere(Db::parseParam('handled', 0));
            }
        }

        $query->orderBy($this->getOrderBy(['counter', 'handled']));
        $total = clone $query;
        $total = $total->count();

        $rows = [];
        $formatter = Craft::$app->getFormatter();

        foreach ($query->all() as $row) {
            $lastHit = DateTimeHelper::toDateTime($row->getAttribute('dateLastHit'));

            $row = [
                'id' => $row->getAttribute('id'),
                'title' => $row->getAttribute('urlPath'),
                'urlPath' => $row->getAttribute('urlPath'),
                'hits' => $row->getAttribute('counter'),
                'siteId' => $row->getAttribute('siteId'),
                'lastHit' => $formatter->asDatetime($lastHit, Locale::LENGTH_SHORT),
                'site' => Craft::$app->getSites()->getSiteById($row->getAttribute('siteId'))->name,
                'hasRedirect' => $this->getHasRedirect($row),
            ];

            $rows[] = $row;
        }

        $from = ($page - 1) * $limit + 1;
        $lastPage = (int)ceil($total / $limit);
        $to = intval($page) === intval($lastPage) ? $total : ($page * $limit);

        return $this->asJson([
            'pagination' => [
                'total' => (int)$total,
                'per_page' => (int)$limit,
                'current_page' => (int)$page,
                'last_page' => (int)$lastPage,
                'next_page_url' => self::NOT_FOUND_BASE,
                'prev_page_url' => self::NOT_FOUND_BASE,
                'from' => (int)(($page * $limit) - $limit) + 1,
                'to' => (int)$to,
            ],
            'data' => $rows,
        ]);
    }

    private function getHasRedirect($row)
    {
        if ($row->getAttribute('handled')) {
            return true;
        }

        $url = UrlHelper::cpUrl("seo-fields/redirects/add",
            ["pattern" => $row->getAttribute('urlPath'), "site" => $row->getAttribute('siteId'), "record" => $row->id]
        );
        $row->setAttribute('referrer', $url);
        return $row;
    }

    /**
     * Only columns the tables can sort on are allowed, the request params are never used in the query directly
     */
    private function getOrderBy(array $allowedFields): array
    {
        $sort = $this->request->getQueryParam('sort');
        $field = $sort[0]['sortField'] ?? null;
        $direction = $sort[0]['direction'] ?? null;

        if (!in_array($field, $allowedFields, true)) {
            return ['counter' => SORT_DESC];
        }

        return [$field => $direction === 'desc' ? SORT_DESC : SORT_ASC];
    }

    public function actionRedirects()
    {
        $this->requirePermission('seo-fields:redirects');

        $search = $this->request->getQueryParam('search');

        $page = max(1, (int)$this->request->getQueryParam('page', 1));

        $limit = 20;
        $offset = ($page - 1) * $limit;

        $query = RedirectRecord::find();
        $query->limit($limit);
        $query->offset($offset);

        $site = $this->request->getQueryParam('site');
        if ($site) {
            $site = Craft::$app->getSites()->getSiteByHandle($site);
            $query->orWhere(Db::parseParam('siteId', [$site->id, null], 'IN'));
        }

        if ($search) {
            $query->andWhere([
                'or',
                ['like', 'pattern', $search],
                ['like', 'redirect', $search],
            ]);
        }

        $query->orderBy($this->getOrderBy(['counter', 'matchType', 'dateLastHit', 'method']));
        $total = clone $query;
        $total = $total->count();

        $rows = [];
        $formatter = Craft::$app->getFormatter();

        $types = [
            'exact' => 'Exact match',
            'regexMatch' => 'Regex match',
        ];

        foreach ($query->all() as $row) {
            $lastHit = DateTimeHelper::toDateTime($row->getAttribute('dateLastHit'));
            $row = [
                'url' => UrlHelper::cpUrl("seo-fields/redirects/edit/{$row->getAttribute('id')}"),
                'id' => $row->getAttribute('id'),
                'title' => $row->getAttribute('pattern'),
                'redirect' => $row->getAttribute('redirect'),
                'counter' => $row->getAttribute('counter'),
                'site' => !$row->getAttribute('siteId') ? "All" : Craft::$app->getSites()->getSiteById($row->getAttribute('siteId'))->name,
                'lastHit' => $lastHit ? $formatter->asDatetime($lastHit, Locale::LENGTH_SHORT) : "",
                'method' => $row->getAttribute('method'),
                'matchType' => $types[$row->getAttribute('matchType')],
            ];

            $rows[] = $row;
        }

        $from = ($page - 1) * $limit + 1;
        $lastPage = (int)ceil($total / $limit);
        $to = (int)$page === $lastPage ? $total : ($page * $limit);

        return $this->asJson([
            'pagination' => [
                'total' => (int)$total,
                'per_page' => (int)$limit,
                'current_page' => (int)$page,
                'last_page' => (int)$lastPage,
                'next_page_url' => self::REDIRECT_BASE,
                'prev_page_url' => self::REDIRECT_BASE,
                'from' => (int)$from,
                'to' => (int)$to,
            ],
            'data' => $rows,
        ]);
    }
}
