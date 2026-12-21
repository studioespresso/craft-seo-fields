---
title: Plugin settings - SEO Fields
prev: false
next: false
head:
  - - meta
    - name: description
      content: hello
  - - meta
    - name: keywords
      content: super duper SEO
---
 
# Plugin settings

The following options can be set in `config/craft/seo-fields.php`. Publish the default file with:

```bash
php artisan vendor:publish --tag=seo-fields
```

## pluginLabel
How the plugin is labelled in the CP's sidebar, defaults to ``SEO``

## titleSeperator
Defaults to ``-``

## robotsPerSite
Whether robots.txt should be set per site, defautls to ``false``

## fieldHandle
This is the handle your SEO Fields - field has, defaults to ``seo`` but make sure to change this setting should your field be named differently.

## notFoundLimit
The maximum number of "not found" or 404 items to track, defaults to 10000. 

## schemaOptions
Additional options to be listed in the Schema options per section.
This take an array of :
- the class of the Schema object (base on [spatie/schema-org](https://github.com/spatie/schema-org))
- the label you want it be listed as

For example:

````php
    "schemaOptions" => [
        get_class(\Spatie\SchemaOrg\Schema::recipe()) => 'Recipe'
    ],
````

## siteEntityOptions
Additional options to be listed in the site entity type dropdown in the Schema.org CP section.
This takes an array of :
- the class of the Schema object (based on [spatie/schema-org](https://github.com/spatie/schema-org))
- the label you want it be listed as

For example:

````php
    "siteEntityOptions" => [
        get_class(\Spatie\SchemaOrg\Schema::sportsOrganization()) => 'Sports Organization'
    ],
````

## logicallySeperatedSiteGroups <Badge type="tip" text="^4.1.3" />
Depending on your Craft CMS setup, you may have multiple site groups that are logically separated from each other. For example, you may have a site group for your main website and another site group for a secondary brand.

If this is the case, you can enable the `logicallySeperatedSiteGroups` setting. This will ensure that alternate links will only be generated for sites within the same site group.


