<?php

namespace Seppitm\ExtendedBBCode;

use s9e\TextFormatter\Configurator;

/** Registers the legacy tags independently of the composer button settings. */
final class ConfigureFormatter
{
    public function __invoke(Configurator $configurator): void
    {
        foreach (TranslateFormatterLabels::LABELS as $parameter => [, $fallback]) {
            $configurator->rendering->parameters[$parameter] = $fallback;
        }

        if ($configurator->javascript && !in_array('setParameter', $configurator->javascript->exports, true)) {
            $configurator->javascript->exports[] = 'setParameter';
        }

        $this->add($configurator, 'right', '[right]{TEXT}[/right]', '<div style="text-align: right;">{TEXT}</div>');
        $this->add($configurator, 'justify', '[justify]{TEXT}[/justify]', '<div style="text-align: justify;">{TEXT}</div>');
        $this->add($configurator, 'hr', '[hr]', '<hr style="border-top: 1px solid var(--muted-color);"/>');
        $this->add($configurator, 'indent', '[indent={NUMBER}]{TEXT}[/indent]', '<div style="padding-left: {NUMBER}px;">{TEXT}</div>');
        $this->add($configurator, 'gdoc', '[gdoc]{URL}[/gdoc]', '<div class="bbextend-gdoc"><a href="{URL}" target="_blank" rel="noopener noreferrer"><i class="fas fa-file-word"></i> View Google Doc</a></div>');

        $this->add(
            $configurator,
            'spoiler',
            '[spoiler title={TEXT2;optional}]{TEXT}[/spoiler]',
            '<details class="flarumite-spoiler"><summary>'
                .'<span class="flarumite-spoiler--title flarumite-spoiler--title-closed">'
                    .'<span class="flarumite-spoiler--custom-text">{TEXT2}</span>'
                    .'<span class="flarumite-spoiler--default-text"><xsl:value-of select="$extendedBBCode_spoilerClosed"/></span>'
                .'</span>'
                .'<span class="flarumite-spoiler--title flarumite-spoiler--title-open">'
                    .'<span class="flarumite-spoiler--custom-text">{TEXT2}</span>'
                    .'<span class="flarumite-spoiler--default-text"><xsl:value-of select="$extendedBBCode_spoilerOpen"/></span>'
                .'</span>'
            .'</summary><div class="flarumite-spoiler--content">{TEXT}</div></details>'
        );

        $simpleAlerts = [
            'awarning' => [' aaerror', '<strong><xsl:value-of select="$extendedBBCode_bwarning"/>! </strong>'],
            'asuccess' => [' aasuccess', ''],
            'ainfo' => [' aainfo', ''],
            'abasic' => ['', ''],
        ];

        foreach ($simpleAlerts as $tag => [$kind, $label]) {
            $this->add($configurator, $tag, "[$tag]{TEXT}[/$tag]", '<div id="aaalertbody"><div class="aaalert'.$kind.'"><div class="aainner">'.$label.'{TEXT}</div></div></div>');
        }

        $customColors = ' style="color: {COLOR}; background-color: {COLOR2}; border-color: {COLOR3};"';
        $customSimple = '<div id="aaalertbody"><div class="aaalert"><div class="aainner"'.$customColors.'>{TEXT}</div></div></div>';
        $this->add($configurator, 'acustom', '[acustom]{COLOR},{COLOR2},{COLOR3},{TEXT}[/acustom]', $customSimple);
        $this->add($configurator, 'bcustom', '[bcustom]title={TEXT} font={COLOR} bg={COLOR2} border={COLOR3}[/bcustom]', $customSimple);

        foreach (['error', 'success', 'warning', 'notice'] as $kind) {
            $tag = 'b'.$kind;
            $this->add($configurator, $tag, "[$tag]{TEXT}[/$tag]", '<div id="aaalertbody"><div class="bbalert-box bb'.$kind.'"><span><xsl:value-of select="$extendedBBCode_'.$tag.'"/>: </span>{TEXT}</div></div>');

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
}
