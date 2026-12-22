<?php

namespace Seppitm\ExtendedBBCode;

final class CodeCatalog
{
    public const ID = 'seppitm-extended-bbcode';

    public static function all(): array
    {
        return json_decode(
            file_get_contents(__DIR__.'/../resources/bbcodes.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }

    public static function settingKey(string $tag): string
    {
        return self::ID.'.button.'.$tag;
    }
}
