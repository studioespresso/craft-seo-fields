# SEO Fields Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/) and this project adheres to [Semantic Versioning](http://semver.org/).

## 5.5.1 - 2026-12-28
### Fixed
- Fixed an issue where a copy of the site's SEO settings was saved in the content of every entry. Run `php craft resave/entries` to remove existing copies.
- Fixed errors when getting the meta title, meta description, social title or social image from a field value outside of a rendered page. ([#153](https://github.com/studioespresso/craft-seo-fields/issues/153))

## 5.5.0 - 2026-12-28
### Added
- Added an llms.txt screen to manage the content of `/llms.txt` per site, with its own user permission. ([docs](https://studioespresso.github.io/craft-seo-fields/llms.html))

### Security
- All control panel pages and actions now check the user's SEO Fields permissions.
- Fixed SQL injection vulnerabilities in the redirects and 404 overviews.

### Changed
- Clearing all redirects now requires an admin account.
- The robots.txt and sitemap.xml screens now show a message after saving, and have a save option with the ⌘S/Ctrl+S shortcut.
- Sitemap settings are now always per site. The deprecated `sitemapPerSite` setting no longer has any effect.
- Invalid rows in a CSV import are now reported instead of being imported anyway.

### Fixed
- Fixed an error when searching redirects or 404's for text with a quote in it.
- Fixed an error that could occur when multiple requests cleaned up old 404's at the same time. ([#160](https://github.com/studioespresso/craft-seo-fields/pull/160))
- Fixed a blank page when opening SEO Fields as a user who only has the Schema.org permission.
- Fixed importing redirects to full urls from a CSV file. ([#161](https://github.com/studioespresso/craft-seo-fields/issues/161))
- Fixed a bug where saving the sitemap.xml or robots.txt settings of one site could overwrite the settings of the primary site.

## 5.4.6 - 2026-07-10
### Fixed
- Small fix for long urls that would run out of the preview box.

## 5.4.5 - 2026-05-08
### Fixed
- Fixed an issue where the "create redirect" link would not be correctly formatted in installs with only one site. ([#146](https://github.com/studioespresso/craft-seo-fields/issues/146))

## 5.4.4 - 2026-04-03
### Fixed
- Fixed robots.txt saving to the wrong site in multi-site setups
- Fixed deprecated setter methods on SeoFieldModel triggering deprecation warnings on every page load

## 5.4.3 - 2026-03-20

## 5.4.2 - 2026-03-19
### Fixed
- The schema.org debug panel now links to the correct panel.

## 5.4.1 - 2026-03-18
### Fixed
- Fix for overwriting schema title and description in template

## 5.4.0 - 2026-03-17
### Added
- Added improved Schema.org API
- Added global "organization" schema settings
- Added support for setting a schema type per entry
- Added a panel in the debug bar to view the schema and any errors it may contain

## 5.3.2 - 2026-03-12
### Fixed
- Fixed incorrect variable name in export code

## 5.3.1 - 2026-03-10
### Fixed
- Allow openspout/openspout 4.x and 5.x

## 5.3.0 - 2026-03-09
### Added
- Added support for exporting redirects to xlsx.

## 5.2.2 - 2025-12-30
### Fixed
- Fixed validation for creating redirects with full urls as source urls. ([#130](https://github.com/studioespresso/craft-seo-fields/issues/130))

## 5.2.1 - 2025-11-02
### Added
- Added the ``$logicallySeperatedSiteGroups`` setting, which allows for separating site groups in alternate links.

## 5.2.0 - 2025-10-28
### Added
- 404's can now be filtered filtered by wether they have been handled or not in the CP overview.

## 5.1.2 - 2025-08-21
### Fixed
- Fixed an error that would happen when clearing the set url for a section ([#116](https://github.com/studioespresso/craft-seo-fields/issues/116))

## 5.1.1 - 2025-08-06
### Fixed
- Show the site switcher on /seo-fields/sitemap ([#113](https://github.com/studioespresso/craft-seo-fields/issues/113))

## 5.1.0 - 2025-08-04
### Added
- ``sitemapPerSite`` is now enabled by default, falling back to the primary site's data if no configuration exists for the current site ([#113](https://github.com/studioespresso/craft-seo-fields/issues/113))
- Added support for importing data into an SEOField field with FeedMe ([#109](https://github.com/studioespresso/craft-seo-fields/pull/109) - PR by [@Numkil](https://github.com/Numkil))
### Fixed
- Fixed an issue with deprecation notices in ElementSeoBehaviour ([#114](https://github.com/studioespresso/craft-seo-fields/issues/114))
- Fixed a warning when no schema settings where defined

## 5.0.7 - 2025-05-08
### Fixed 
- Fixed an issue with overwriting SEO fields in templates ([#110](https://github.com/studioespresso/craft-seo-fields/issues/110))

## 5.0.6 - 2025-04-16
### Fixed
- Urls in sitemaps are now encoding to ensure correct parsing of special characters

## 5.0.5 - 2025-03-23
### Added
- Redirect can now be sorted by match type
- ### Fixed
- Fixed an error when sorting 4O4's
- Automatically created redirects now take the full path into account, not just the slug ([#105](https://github.com/studioespresso/craft-seo-fields/issues/105))
- Pages without a Schema type now default to WebPage
- Automatic redirects are no longer being created for temporary slugs ([#106](https://github.com/studioespresso/craft-seo-fields/issues/106))

## 5.0.4 - 2025-01-03
### Removed
- Removed Sprig dependency

## 5.0.3 - 2024-12-23
### Fixed
- Fixed regex redirection to full external urls ([#101](https://github.com/studioespresso/craft-seo-fields/issues/101))
- Fixed install error when using Postgres ([#97](https://github.com/studioespresso/craft-seo-fields/pull/97))


## 5.0.2 - 2024-07-08
### Fixed
- Fixed missing behaviour for categories ([#95](https://github.com/studioespresso/craft-seo-fields/issues/95))

## 5.0.1 - 2024-07-07
### Fixed
- Fixed missing behaviour for categories ([#95](https://github.com/studioespresso/craft-seo-fields/issues/95))

## 5.0.0 - 2024-05-22
### Fixed
- Fixed an error with fields that don't use "seo" as a handle ([#94](https://github.com/studioespresso/craft-seo-fields/issues/94))
- Fixed an error where meta description would never be rendered

## 5.0.0-beta.1 - 2024-03-23
### Added
- Updated Craft 5 release with the latest fixes from Craft 4.


## 5.0.0-alpha.1 - 2023-12-24
### Added
- Initial Craft 5 support 🚀

## 4.0.7 - 2024-03-15
### Fixed
- Fixed an issue for sites that use a database column prefix

## 4.0.6 - 2024-02-27
### Fixed
- Fixed support for Commerce Products ([#92](https://github.com/studioespresso/craft-seo-fields/issues/92))

## 4.0.5 - 2024-02-16
### Fixed
- Change schema version to fix an issue with migrations from 4.0.0 not being applied correctly.

## 4.0.4 - 2024-02-05
### Fixed
- Fixed an issue where the "Allow sitename to be hidden" option would not work ([#90](https://github.com/studioespresso/craft-seo-fields/issues/90))


## 4.0.3 - 2024-02-05
### Fixed
- Fixed a permissions issue on sites with multiple users and user groups


## 4.0.2 - 2024-01-21
### Fixed
- Fixed getting schema data for multi-site setups

## 4.0.1 - 2024-01-21
### Fixed
- Fixed on issue on the schema settings screen, when no settings had been defined yet

## 4.0.0 - 2024-01-20
### Added
- Initial Craft 5 support 🚀


## 3.3.8.1 - 2023-11-24
### Fixed
- Fixed a twig syntax error ([#88](https://github.com/studioespresso/craft-seo-fields/pull/88))


## 3.3.8 - 2023-11-23
### Fixed
- Redirects and 404's now works for users that only have access to 1 site. ([#87](https://github.com/studioespresso/craft-seo-fields/issues/87))



## 3.3.7 - 2023-11-19
### Fixed
- Fixed an issue where page title wouldn't be used as fallback meta title ([#86](https://github.com/studioespresso/craft-seo-fields/issues/86))


## 3.3.6 - 2023-11-15
### Fixed
- Final fix for pagination on redirects & 404's ([#85](https://github.com/studioespresso/craft-seo-fields/pull/85))

## 3.3.5 - 2023-11-09
### Fixed
- Temporary fix for incomplete pagination on redirects ([#85](https://github.com/studioespresso/craft-seo-fields/pull/85))


## 3.3.4 - 2023-10-14
### Fixed
- Fixed an error where deleted sections were still shown in the sitemap settings ([#82](https://github.com/studioespresso/craft-seo-fields/issues/82))


## 3.3.3 - 2023-09-18
### Fixed
- Fixed an error when using a custom meta template ([#81](https://github.com/studioespresso/craft-seo-fields/issues/81))


## 3.3.2 - 2023-09-13
### Fixed
- Fixed an issue where sitemaps couldn't be saved for different sites

## 3.3.1 - 2023-08-08
### Fixed
- Permissions for defaults are now really fixed ([#77](https://github.com/studioespresso/craft-seo-fields/issues/77))
- Canoncial urls now take into account pagination and multsite subfolders ([#78](https://github.com/studioespresso/craft-seo-fields/issues/78))


## 3.3.0 - 2023-07-24
### Added
- Overview of 404s and redirects are now using Craft's internal adminTable, making them much more performant.

### Fixed
- Fixed a permissions issue where users would never get to see the "Default" menu ([#77](https://github.com/studioespresso/craft-seo-fields/issues/77))
- Removed the self-referencing canonical on 404 pages ([#71](https://github.com/studioespresso/craft-seo-fields/issues/71))
- Use full path for canonical URLs ([#78](https://github.com/studioespresso/craft-seo-fields/issues/78))

## 3.2.4 - 2023-06-30
### Fixed
- Fixed an error in the sitemap query where we were checking an incorrect collumn and not all items would be returned 

## 3.2.3 - 2023-06-08
### Fixed
- Fixed issue where redirect would always get a ? appended

## 3.2.2 - 2023-06-08
### Fixed
- Fixed issue where query parameters would be discarded on redirect
- Fixed issue where 404's wouldn't always be saved.


## 3.2.1 - 2023-04-04
### Fixed
- Fixed issue where elements weren't included in sitemaps in some cases ([#70](https://github.com/studioespresso/craft-seo-fields/issues/70))

## 3.2.0 - 2022-12-29
### Added
- 404's can now be filtered by All, handled only, not handled only
- Regex matching for redirects

## Fixed
- Imported redirects are assigned a valued sourceMatch again [#67](https://github.com/studioespresso/craft-seo-fields/issues/67)

## 3.1.2 - 2022-10-20
### Fixed
- Fixed an issue with an incorrect return type 

## 3.1.1 - 2022-10-15
### Fixed
- Fixed an issue where users with limited permissions would still be redirects to the defaults tab ([#65](https://github.com/studioespresso/craft-seo-fields/issues/65))

## 3.1.0 - 2022-10-03
### Added
- Redirects can now be site to ignore query parameters in the source url

## 3.0.5 - 2022-06-02
### Fixed
- Fixed an issue with canoncial urls when the site isn't running on the root url.

## 3.0.4 - 2022-05-24
### Fixed
- Fixed missing class in SeoFieldModel
- Fixed an issue with Twitter share images

## 3.0.3 - 2022-05-22
### Fixed
- Fixed a type error in the Robots & Sitemap controllers ([#60](https://github.com/studioespresso/craft-seo-fields/issues/60))

## 3.0.2 - 2022-05-11
### Fixed
- Fixed a error with plugin permissions

## 3.0.1 - 2022-05-05
### Fixed
- Fixed a PHP error when added a field

## 3.0.0 - 2022-05-01
### Added
- Craft 4 🚀

## 3.0.0-beta.1 - 2022-03-02
### Added
- Craft CMS 4 compatibility

## 2.0.8 - 2022-04-22
### Fixed
- Removed dump

## 2.0.7 - 2022-04-20
### Fixed
- Query parameters are no longer included in canoncial urls

## 2.0.6 - 2022-03-15
### Fixed
- Fixed in issue where ``dateModified`` properties in sitemap.xml could in incorrect.

## 2.0.5 - 2022-01-10
### Fixed
- Fixed an error when deleting a section ([#48](https://github.com/studioespresso/craft-seo-fields/issues/48))

## 2.0.4 - 2021-12-06
### Fixed
- Beter fix for the 404 overview page when referral urls are really long

## 2.0.3
### Fixed
- Fixed a layout issue on the 404 overview page when referral urls are really long

## 2.0.2
### Fixed
- Better handing for redirects that apply to all site ids

## 2.0.1
### Fixed
- Fixed an issue with redirect imports and league/csv

## 2.0.0
### Added
- 404 tracking
- Redirects
- The plugin label in the sidebar can be changed in settings

### Changes
- Defaults is now renamed to "Meta" in the CP sidebar

## 2.0.0-beta.4
### Fixed
- Fixed issue with alternate links

## 2.0.0-beta.3
### Fixed
- Allow league/csv 8.2 or 9.x

## 2.0.0-beta.2
### Fixed
- Added self-referencing hreflang tag
- Fixed hrefland links for homepages 

## 2.0.0-beta.1
### Added
- 404 tracking
- Redirects
- The plugin label in the sidebar can be changed in settings

### Changes
- Defaults is now renamed to "Meta" in the CP sidebar

## 1.2.3 - 2021-04-26
### Fixed
- Fixed an issue with disabled entries showing up in sitemaps ([#30](https://github.com/studioespresso/craft-seo-fields/pull/30))


## 1.2.2 - 2021-02-03
### Fixed
- Fixed an issue with sitemap querries on installed that use a tableprefix.

## 1.2.1 - 2020-10-16
### Fixed
- Fixed an issue where deleted sites were still included in queries


## 1.2.0 - 2020-10-15
### Added
- Added support for 3.5's option to disable sites [#28](https://github.com/studioespresso/craft-seo-fields/issues/28)

## 1.1.0 - 2020-10-08
### Added
- It's now possible to overwrite each SEO file in template. Docs can be found [here](https://studioespresso.github.io/craft-seo-fields/templating.html#overwriting-field-values)


## 1.0.9 - 2020-08-09
### Fixed
- Fixed an issue with the meta querries in Craft 3.5

## 1.0.8 - 2020-08-05
### Fixed
- Fixed an issue with the sitemap querries in Craft 3.5

## 1.0.7 - 2020-06-05
### Fixed
- Fixed an issue with installs that use a table prefix
- Fixed an issue with date formats in the sitemaps

## 1.0.6 - 2020-04-13
### Fixed
- Fixed a crash when a section that was included in the sitemap was deleted. ([#21](https://github.com/studioespresso/craft-seo-fields/issues/21))

## 1.0.5 - 2019-12-06
### Fixed
- Fixed an issue with rendering robots.txt templates

## 1.0.4 - 2019-11-27
### Fixed 
- Fixed lastmod date format in sitemaps ([#17](https://github.com/studioespresso/craft-seo-fields/issues/17))

## 1.0.3 - 2019-10-31
### Fixed
- Fixed a an issue with sitemap detail routing ([#15](https://github.com/studioespresso/craft-seo-fields/issues/15))
- Fixed a crash when viewing entries ([#16](https://github.com/studioespresso/craft-seo-fields/issues/16))

## 1.0.2 - 2019-10-30
### Fixed
- Fixed an issue where sitemaps for section were not being cached correctly. ([#14](https://github.com/studioespresso/craft-seo-fields/issues/14))


## 1.0.1 - 2019-08-13
### Fixed
- Fixed an issue where sitemaps weren't accessible for anonymous users. ([#11](https://github.com/studioespresso/craft-seo-fields/issues/11))

## 1.0.0 - 2019-04-17
### Added
- Initial release 🎉
