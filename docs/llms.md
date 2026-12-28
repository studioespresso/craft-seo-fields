---
title: llms.txt - SEO Fields
prev: false
next: false
---

# llms.txt

An [llms.txt](https://llmstxt.org) file gives AI tools a short overview of your site in Markdown, with links to your most important pages. It's a proposed standard and not every AI tool uses it, so consider it optional.

Go to **SEO → llms.txt** in the control panel and enter the content. It's served at `/llms.txt`, exactly as entered: Twig is not rendered.

```markdown
# Site name

> A one-sentence summary of what this site is about.

## Products

- [Windows](https://example.com/windows): Our range of windows
```

The content can be up to about 60 KB per site.

Leave the field empty to disable it. The plugin then leaves `/llms.txt` alone, so you can still use a route or template of your own.

### Multisite

Each site has its own content. New sites start out empty.

### Permissions

Users need the `llms.txt` permission under SEO Fields to edit the content.
