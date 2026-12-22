<?php

namespace Seppitm\ExtendedBBCode;

use Flarum\Locale\Translator;
use Psr\Http\Message\ServerRequestInterface;
use s9e\TextFormatter\Renderer;

final class TranslateFormatterLabels
{
    public const LABELS = [
        'extendedBBCode_bnotice' => ['seppitm-extended-bbcode.lib.codes.bnotice', 'Notice'],
        'extendedBBCode_bwarning' => ['seppitm-extended-bbcode.lib.codes.bwarning', 'Warning'],
        'extendedBBCode_bsuccess' => ['seppitm-extended-bbcode.lib.codes.bsuccess', 'Success'],
        'extendedBBCode_berror' => ['seppitm-extended-bbcode.lib.codes.berror', 'Error'],
        'extendedBBCode_spoilerClosed' => ['flarumite.spoilers-and-accordions.forum.post.spoiler.closed', 'Click to reveal'],
        'extendedBBCode_spoilerOpen' => ['flarumite.spoilers-and-accordions.forum.post.spoiler.open', 'Click to hide'],
    ];

    public function __construct(private Translator $translator)
    {
    }

    public function __invoke(Renderer $renderer, mixed $context, string $xml, ?ServerRequestInterface $request = null): string
    {
        $locale = $request?->getAttribute('locale');

        foreach (self::LABELS as $parameter => [$key, $fallback]) {
            $label = $this->translator->trans($key, [], null, $locale);
            $renderer->setParameter($parameter, $label === $key ? $fallback : $label);
        }

        return $xml;
    }
}
