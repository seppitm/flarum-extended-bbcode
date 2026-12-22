# Extended BBCode for Flarum

Extra composer buttons, accessible expandable spoilers, and alert boxes for Flarum 2.1. Supports both the standard editor and FoF Rich Text.

Every button has an independent setting in **Administration → Extensions → Extended BBCode**. The settings only control the toolbar. All custom BBCode rules remain active, so old posts are still rendered and authors can type the tags manually.

The extension omits existing editor actions from the default toolbar. Standard BBCode fallback buttons are off by default and are suppressed when the current editor already offers the same action. One standard variant of each alert type is enabled by default; alternative and custom-color alert buttons are opt-in.

## Installation

Requires Flarum 2.1+, PHP 8.3+ and `flarum/bbcode`. FoF Rich Text and Flarum Markdown are optional.

If migrating from `ramesh-dada/bbcode-alerts`, `defendervex/bbextend` or `flarumite/simple-spoilers`, disable and remove those packages with Composer before installing this extension. Retain the existing database and clear the Flarum cache after installing. The original custom BBCode syntax remains supported, including existing stored TextFormatter tags.

```bash
composer config repositories.seppitm-extended-bbcode vcs https://github.com/seppitm/flarum-extended-bbcode.git
composer require seppitm/flarum-extended-bbcode:^0.1
php flarum cache:clear
```

Enable Extended BBCode in the admin panel and choose the desired buttons. The published JavaScript bundles are included in `js/dist`.

In FoF Rich Text, the buttons insert editable BBCode around the current selection and preserve it when switching to the standard editor. The forum preview and published posts display the rendered formatting.

## Supported formatting

| Tag | Example |
| --- | --- |
| Right alignment | `[right]Text[/right]` |
| Justification | `[justify]Text[/justify]` |
| Indent | `[indent=20]Text[/indent]` |
| Horizontal rule | `[hr]` |
| Google Docs link | `[gdoc]https://docs.google.com/document/d/…[/gdoc]` |
| Expandable spoiler | `[spoiler title="Show details"]Text[/spoiler]` |

The built-in BBCode buttons from the old BBExtend toolbar are also available: underline, center, size, color, bold, italic, strikethrough, code and quote. Google Docs are rendered as ordinary safe links, preserving access to linked documents without injecting remote document markup into the forum.

## Alert variants

Basic, informational, warning, success and error boxes support their original syntax:

```text
[abasic]A basic message.[/abasic]
[ainfo]Information.[/ainfo]
[awarning]Warning.[/awarning]
[asuccess]Success.[/asuccess]
[bnotice]A notice.[/bnotice]
[bwarning]A warning.[/bwarning]
[bsuccess]A success message.[/bsuccess]
[berror]An error message.[/berror]
[acustom]red,black,green,Custom message.[/acustom]
[bcustom]title=Custom message font=red bg=white border=green[/bcustom]
[cnotice]red,white,green,Title,Message.[/cnotice]
[dwarning title="Title" font="red" bg="white" border="green"]Message.[/dwarning]
```

The remaining `cwarning`, `csuccess`, `cerror`, `dnotice`, `dsuccess` and `derror` tags use the same respective C and D formats. The TextFormatter validates the color and URL values.

Alerts and spoilers use the full available post width. The default alert headings and spoiler captions follow the viewer's forum language. Custom headings are kept as entered.

With Flarum Markdown enabled, the standard alerts, spoilers and attribute-style `dnotice`, `dwarning`, `dsuccess` and `derror` also support Markdown content, including lists, links and emphasis. Legacy `acustom`, `bcustom` and comma-style `c…` alerts store their text in attributes, so those formats display plain text. Use a standard or D-format alert for Markdown content.

## Development

```bash
cd js
npm ci
npm test
npm run build
```

The formatter regression test can be run with an existing Flarum Composer autoloader and PHP's XSL extension:

```bash
php tests/formatter.php /path/to/flarum/vendor/autoload.php
```

## Credits

The legacy syntax and styling come from these three MIT-licensed extensions:

- [BBCode Alerts](https://github.com/ramesh-dada/bbcode-alerts) by RameshDADA.
- [BBExtend](https://packagist.org/packages/defendervex/bbextend) by DefenderVex.
- [Simple Spoilers](https://packagist.org/packages/flarumite/simple-spoilers) by Flarumite.

BBCode Alerts attributes its CSS to [Pure HTML + CSS alerts with dismiss](https://codepen.io/rlemon/pen/vmIlC) by rlemon (MIT) and the [CSS Notification Boxes tutorial](https://www.cssportal.com/blog/css-notification-boxes/) by CSSPortal. German spoiler captions come from [Flarum German](https://github.com/flarum-lang/german) (MIT).

The MIT copyright and permission notices are retained in `LICENSE`. The original styles use Flarum 2's theme variables and Font Awesome when necessary.
