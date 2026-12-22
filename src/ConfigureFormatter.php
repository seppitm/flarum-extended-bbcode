<?php

namespace Seppitm\ExtendedBBCode;

use Flarum\Locale\Translator;
use s9e\TextFormatter\Configurator;

/** Registers the legacy tags independently of the composer button settings. */
final class ConfigureFormatter
{
    public function __construct(private ?Translator $translator = null)
    {
    }

    public function __invoke(Configurator $configurator): void
    {
        $this->add($configurator, 'right', '[right]{TEXT}[/right]', '<div style="text-align: right;">{TEXT}</div>');
        $this->add($configurator, 'justify', '[justify]{TEXT}[/justify]', '<div style="text-align: justify;">{TEXT}</div>');
        $this->add($configurator, 'hr', '[hr]', '<hr style="border-top: 1px solid var(--muted-color);"/>');
        $this->add($configurator, 'indent', '[indent={NUMBER}]{TEXT}[/indent]', '<div style="padding-left: {NUMBER}px;">{TEXT}</div>');
        $this->add($configurator, 'gdoc', '[gdoc]{URL}[/gdoc]', '<div class="bbextend-gdoc"><a href="{URL}" target="_blank" rel="noopener noreferrer"><i class="fas fa-file-word"></i> View Google Doc</a></div>');

        $closed = $this->spoilerLabel('closed', 'Click to reveal');
        $open = $this->spoilerLabel('open', 'Click to hide');
        $this->add(
            $configurator,
            'spoiler',
            '[spoiler title={TEXT2;optional}]{TEXT}[/spoiler]',
            '<details class="flarumite-spoiler"><summary>'
                .'<span class="flarumite-spoiler--title flarumite-spoiler--title-closed">'
                    .'<span class="flarumite-spoiler--custom-text">{TEXT2}</span>'
                    .'<span class="flarumite-spoiler--default-text">'.$closed.'</span>'
                .'</span>'
                .'<span class="flarumite-spoiler--title flarumite-spoiler--title-open">'
                    .'<span class="flarumite-spoiler--custom-text">{TEXT2}</span>'
                    .'<span class="flarumite-spoiler--default-text">'.$open.'</span>'
                .'</span>'
            .'</summary><div class="flarumite-spoiler--content">{TEXT}</div></details>'
        );

        $simpleAlerts = [
            'awarning' => [' aaerror', '<strong>Warning! </strong>'],
            'asuccess' => [' aasuccess', ''],
            'ainfo' => [' aainfo', ''],
            'abasic' => ['', ''],
        ];

        foreach ($simpleAlerts as $tag => [$kind, $label]) {
            $this->add($configurator, $tag, "[$tag]{TEXT}[/$tag]", '<div id="aaalertbody"><div class="aaalert'.$kind.'"><p class="aainner">'.$label.'{TEXT}</p></div></div>');
        }

        $customColors = ' style="color: {COLOR}; background-color: {COLOR2}; border-color: {COLOR3};"';
        $customSimple = '<div id="aaalertbody"><div class="aaalert"><p class="aainner"'.$customColors.'>{TEXT}</p></div></div>';
        $this->add($configurator, 'acustom', '[acustom]{COLOR},{COLOR2},{COLOR3},{TEXT}[/acustom]', $customSimple);
        $this->add($configurator, 'bcustom', '[bcustom]title={TEXT} font={COLOR} bg={COLOR2} border={COLOR3}[/bcustom]', $customSimple);

        foreach (['error' => 'ERROR', 'success' => 'SUCCESS', 'warning' => 'WARNING', 'notice' => 'Notice'] as $kind => $label) {
            $tag = 'b'.$kind;
            $this->add($configurator, $tag, "[$tag]{TEXT}[/$tag]", '<div id="aaalertbody"><div class="bbalert-box bb'.$kind.'"><span>'.$label.': </span>{TEXT}</div></div>');

            $customBox = '<div id="aaalertbody"><div class="bbalert-box bb'.$kind.'"'.$customColors.'><span>{TEXT}: </span>{TEXT2}</div></div>';
            $tag = 'c'.$kind;
            $this->add($configurator, $tag, "[$tag]{COLOR},{COLOR2},{COLOR3},{TEXT},{TEXT2}[/$tag]", $customBox);

            $tag = 'd'.$kind;
            $this->add($configurator, $tag, "[$tag title=\"{TEXT}\" font=\"{COLOR}\" bg=\"{COLOR2}\" border=\"{COLOR3}\"]{TEXT2}[/$tag]", $customBox);
        }
    }

    private function add(Configurator $configurator, string $tag, string $usage, string $template): void
    {
        if (!$configurator->BBCodes->exists($tag)) {
            $configurator->BBCodes->addCustom($usage, $template);
        }
    }

    private function spoilerLabel(string $state, string $fallback): string
    {
        return htmlspecialchars(
            $this->translator?->trans('flarumite.spoilers-and-accordions.forum.post.spoiler.'.$state) ?? $fallback,
            ENT_QUOTES | ENT_XML1,
            'UTF-8'
        );
    }
}
