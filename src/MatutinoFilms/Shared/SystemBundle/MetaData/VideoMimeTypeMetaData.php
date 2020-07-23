<?php
namespace MatutinoFilms\SystemBundle\MetaData;

/**
 * Class VideoMimeTypeMetaData
 * @package MatutinoFilms\SystemBundle\MetaData
 */
class VideoMimeTypeMetaData
{
    const MP4 = 'video/mp4';
    const MP4_LABEL = 'MP4';

    public static $videoMimeTypes = [
        self::MP4 => self::MP4_LABEL,
    ];

    public static $videoMimeTypeOptions = [
        self::MP4_LABEL=> self::MP4,
    ];

    public static function getVideoTypes()
    {
        return self::$videoMimeTypes;
    }

    public static function getVideoTypeOptions()
    {
        return self::$videoMimeTypeOptions;
    }
}