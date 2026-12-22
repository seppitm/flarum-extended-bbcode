<?php

namespace Seppitm\ExtendedBBCode;

use s9e\TextFormatter\Configurator;

/** Registers the legacy tags independently of the composer button settings. */
final class ConfigureFormatter
{
    public function __invoke(Configurator $configurator): void
    {
        $this->add($configurator, 'right', '[right]{TEXT}[/right]', '<div class="ExtendedBBCode-alignRight">{TEXT}</div>');
        $this->add($configurator, 'justify', '[justify]{TEXT}[/justify]', '<div class="ExtendedBBCode-justify">{TEXT}</div>');
        $this->add($configurator, 'hr', '[hr]', '<hr class="ExtendedBBCode-rule"/>');
        $this->add($configurator, 'indent', '[indent={NUMBER}]{TEXT}[/indent]', '<div style="padding-inline-start: {NUMBER}px;">{TEXT}</div>');
        $this->add($configurator, 'gdoc', '[gdoc]{URL}[/gdoc]', '<div class="ExtendedBBCode-document"><a href="{URL}" target="_blank" rel="noopener noreferrer">Google Docs</a></div>');

        $this->add(
            $configurator,
            'spoiler',
            '[spoiler title={TEXT2;optional}]{TEXT}[/spoiler]',
            '<details class="ExtendedBBCode-spoiler"><summary><xsl:choose><xsl:when test="@title">{TEXT2}</xsl:when><xsl:otherwise>Spoiler</xsl:otherwise></xsl:choose></summary><div class="ExtendedBBCode-spoilerContent">{TEXT}</div></details>'
        );

        $simpleAlerts = [
            'awarning' => ['warning', 'Warning! '],
            'asuccess' => ['success', ''],
            'ainfo' => ['notice', ''],
            'abasic' => ['neutral', ''],
        ];

        foreach ($simpleAlerts as $tag => [$kind, $label]) {
            $heading = $label === '' ? '' : '<strong>'.$label.'</strong>';
            $this->add($configurator, $tag, "[$tag]{TEXT}[/$tag]", $this->alert($kind, $heading.'{TEXT}', false, 'simple'));
        }

        $this->add($configurator, 'acustom', '[acustom]{COLOR},{COLOR2},{COLOR3},{TEXT}[/acustom]', $this->alert('neutral', '{TEXT}', true, 'simple'));
        $this->add($configurator, 'bcustom', '[bcustom]title={TEXT} font={COLOR} bg={COLOR2} border={COLOR3}[/bcustom]', $this->alert('neutral', '{TEXT}', true, 'simple'));

        foreach (['error' => 'Error', 'success' => 'Success', 'warning' => 'Warning', 'notice' => 'Notice'] as $kind => $label) {
            $tag = 'b'.$kind;
            $this->add($configurator, $tag, "[$tag]{TEXT}[/$tag]", $this->alert($kind, '<strong>'.$label.': </strong>{TEXT}'));

            $tag = 'c'.$kind;
            $this->add($configurator, $tag, "[$tag]{COLOR},{COLOR2},{COLOR3},{TEXT},{TEXT2}[/$tag]", $this->alert($kind, '<strong>{TEXT}: </strong>{TEXT2}', true));

            $tag = 'd'.$kind;
            $this->add($configurator, $tag, "[$tag title=\"{TEXT}\" font=\"{COLOR}\" bg=\"{COLOR2}\" border=\"{COLOR3}\"]{TEXT2}[/$tag]", $this->alert($kind, '<strong>{TEXT}: </strong>{TEXT2}', true));
        }
    }

    private function add(Configurator $configurator, string $tag, string $usage, string $template): void
    {
        if (!$configurator->BBCodes->exists($tag)) {
            $configurator->BBCodes->addCustom($usage, $template);
        }
    }

    private function alert(string $kind, string $content, bool $customColors = false, string $variant = 'boxed'): string
    {
        $style = $customColors ? ' style="color: {COLOR}; background-color: {COLOR2}; border-color: {COLOR3};"' : '';

        return '<div class="ExtendedBBCode-alert ExtendedBBCode-alert--'.$kind.' ExtendedBBCode-alert--'.$variant.'"'.$style.'>'.$content.'</div>';
    }
}
