<?php

/** Run with a Composer autoloader that provides s9e/TextFormatter and PHP's XSL extension. */
$autoload = $argv[1] ?? __DIR__.'/../vendor/autoload.php';
require $autoload;
require_once __DIR__.'/../src/CodeCatalog.php';
require_once __DIR__.'/../src/TranslateFormatterLabels.php';
require_once __DIR__.'/../src/ConfigureFormatter.php';

use Flarum\Locale\Translator;
use s9e\TextFormatter\Configurator;
use Seppitm\ExtendedBBCode\CodeCatalog;
use Seppitm\ExtendedBBCode\ConfigureFormatter;
use Seppitm\ExtendedBBCode\TranslateFormatterLabels;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Yaml\Yaml;

$configurator = new Configurator();
$configurator->rootRules->enableAutoLineBreaks();
foreach (['B', 'I', 'U', 'S', 'CENTER', 'SIZE', 'COLOR', 'CODE', 'QUOTE'] as $tag) {
    $configurator->BBCodes->addFromRepository($tag);
}
$configurator->Litedown;
(new ConfigureFormatter())($configurator);
$bundle = $configurator->finalize();

$count = 0;
foreach (CodeCatalog::all() as $code) {
    $tag = $code['tag'];
    $content = $tag === 'gdoc' ? 'https://docs.google.com/document/d/123' : 'Visible body';
    $input = $code['suffix'] === '' ? $code['prefix'] : $code['prefix'].$content.$code['suffix'];
    $xml = $bundle['parser']->parse($input);
    $html = $bundle['renderer']->render($xml);

    if (!preg_match('/<'.strtoupper($tag).'(?:\s|>)/', $xml)) {
        throw new RuntimeException("Did not parse $tag: $xml");
    }
    if ($tag !== 'hr' && $tag !== 'gdoc' && !str_contains($html, $content)) {
        throw new RuntimeException("Lost content for $tag: $html");
    }
    if (str_contains($html, $code['prefix'])) {
        throw new RuntimeException("Unrendered tag $tag: $html");
    }
    ++$count;
}

// Old stored TextFormatter records with attributes must still render after replacing the extensions.
$legacy = [
    '<r><SPOILER title="Original title"><s>[spoiler title=Original title]</s>Secret<e>[/spoiler]</e></SPOILER></r>' => ['Original title', 'Secret'],
    '<r><DWARNING bg="white" border="blue" font="red" title="Old label"><s>[dwarning title="Old label" font="red" bg="white" border="blue"]</s>Body<e>[/dwarning]</e></DWARNING></r>' => ['Old label', 'Body', 'color:red'],
    '<r><CNOTICE content0="red" content1="black" content2="green" content3="Old title" content4="Old body"><s>[cnotice]</s>red,black,green,Old title,Old body<e>[/cnotice]</e></CNOTICE></r>' => ['Old title', 'Old body', 'border-color:green'],
];

foreach ($legacy as $xml => $expected) {
    $html = $bundle['renderer']->render($xml);
    foreach ($expected as $value) {
        if (!str_contains($html, $value)) {
            throw new RuntimeException("Legacy rendering lost $value: $html");
        }
    }
}

echo "$count BBCode rules and ".count($legacy)." legacy records passed.\n";

$markdown = "\n**Bold** and *italic*\n\n- One\n- Two\n\n[Link](https://example.com)\n";
foreach (['abasic', 'ainfo', 'awarning', 'asuccess', 'bnotice', 'bwarning', 'bsuccess', 'berror', 'spoiler', 'dwarning'] as $tag) {
    $opening = $tag === 'dwarning'
        ? '[dwarning title="Title" font="red" bg="white" border="blue"]'
        : "[$tag]";
    $html = $bundle['renderer']->render($bundle['parser']->parse($opening.$markdown."[/$tag]"));
    foreach (['<strong>Bold</strong>', '<em>italic</em>', '<ul>', '<li>One</li>', '<a href="https://example.com">Link</a>'] as $expected) {
        if (!str_contains($html, $expected) || str_contains($html, "[/$tag]")) {
            throw new RuntimeException("Markdown did not render inside $tag: $html");
        }
    }
}

$translator = new Translator('en');
$translator->addLoader('array', new ArrayLoader());
foreach (['en', 'de'] as $locale) {
    $translator->addResource('array', Yaml::parseFile(__DIR__.'/../resources/locale/'.$locale.'.yml'), $locale);
}
$translateLabels = new TranslateFormatterLabels($translator);
$localizedXml = $bundle['parser']->parse('[bwarning]Body[/bwarning] [berror]Body[/berror] [bsuccess]Body[/bsuccess] [bnotice]Body[/bnotice] [awarning]Body[/awarning] [spoiler]Hidden[/spoiler]');
foreach (['de' => ['Warnung:', 'Fehler:', 'Erfolg:', 'Hinweis:', 'Warnung!', 'Klicke, um zu zeigen', 'Klicke, um zu verstecken'], 'en' => ['Warning:', 'Error:', 'Success:', 'Notice:', 'Warning!', 'Click to reveal', 'Click to hide']] as $locale => $expectedLabels) {
    $translator->setLocale($locale);
    $html = $bundle['renderer']->render($translateLabels($bundle['renderer'], null, $localizedXml));
    foreach ($expectedLabels as $label) {
        if (!str_contains($html, $label)) {
            throw new RuntimeException("Missing $locale label $label: $html");
        }
    }
}

echo "Markdown content and English/German formatter labels passed.\n";
