<?php

namespace Seppitm\ExtendedBBCode;

use Flarum\Extend;

$settings = new Extend\Settings();

foreach (CodeCatalog::all() as $code) {
    $key = CodeCatalog::settingKey($code['tag']);
    $settings->default($key, $code['default']);
    $settings->serializeToForum($key, $key, 'boolval');
}

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->css(__DIR__.'/resources/less/forum.less'),
    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),
    new Extend\Locales(__DIR__.'/resources/locale'),
    (new Extend\Formatter())
        ->configure(ConfigureFormatter::class)
        ->render(TranslateFormatterLabels::class),
    $settings,
];
