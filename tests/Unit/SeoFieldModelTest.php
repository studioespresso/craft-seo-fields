<?php

namespace studioespresso\seofields\tests\Unit;

use PHPUnit\Framework\TestCase;
use studioespresso\seofields\Data\SeoFieldModel;

class SeoFieldModelTest extends TestCase
{
    public function test_stored_values_are_normalized(): void
    {
        $model = new SeoFieldModel([
            'metaTitle' => '',
            'metaDescription' => 'Description',
            'hideSiteName' => '1',
            'facebookImage' => ['12', 13],
            'twitterImage' => '',
            'allowIndexing' => 'maybe',
            'siteId' => '2',
            'unknown' => 'ignored',
        ]);

        $this->assertNull($model->metaTitle);
        $this->assertSame('Description', $model->metaDescription);
        $this->assertTrue($model->hideSiteName);
        $this->assertSame([12, 13], $model->facebookImage);
        $this->assertNull($model->twitterImage);
        $this->assertSame('yes', $model->allowIndexing);
        $this->assertSame(2, $model->siteId);
    }

    public function test_no_index_is_kept(): void
    {
        $this->assertSame('no', new SeoFieldModel(['allowIndexing' => 'no'])->allowIndexing);
    }

    public function test_to_array_only_has_stored_keys(): void
    {
        $values = new SeoFieldModel(['metaTitle' => 'Title', 'siteId' => 1])->toArray();

        $this->assertSame(SeoFieldModel::ATTRIBUTES, array_keys($values));
        $this->assertSame('Title', $values['metaTitle']);
        $this->assertSame($values, new SeoFieldModel($values)->toArray());
    }
}
