<?php
namespace MatutinoFilms\SystemBundle\MetaData;

/**
 * Class VideoTypeMetaData
 * @package MatutinoFilms\SystemBundle\MetaData
 */
class VideoTypeMetaData
{
    const VIDEO_TYPE_IMAGE_LABEL = 'Image';
    const VIDEO_TYPE_IMAGE = 'image';

    const VIDEO_TYPE_VIDEO_LABEL = 'Video';
    const VIDEO_TYPE_VIDEO = 'video';

    const VIDEO_TYPE_MP4_LABEL = 'MP4';
    const VIDEO_TYPE_MP4 = 'mp4';

    const VIDEO_TYPE_VIMEO_LABEL = 'Vimeo';
    const VIDEO_TYPE_VIMEO = 'vimeo';

    const VIDEO_TYPE_YOUTUBE_LABEL = 'YouTube';
    const VIDEO_TYPE_YOUTUBE = 'youtube';

    const VIDEO_TYPE_IMDB_LABEL = 'IMDB';
    const VIDEO_TYPE_IMDB = 'imdb';

    /**
     * @var array
     */
    public static $videoTypes = [
        self::VIDEO_TYPE_IMAGE => self::VIDEO_TYPE_IMAGE_LABEL,
        self::VIDEO_TYPE_VIDEO => self::VIDEO_TYPE_VIDEO_LABEL
    ];

    /**
     * @var array
     */
    public static $videoTypeOptions = [
        self::VIDEO_TYPE_IMAGE_LABEL => self::VIDEO_TYPE_IMAGE,
        self::VIDEO_TYPE_VIDEO_LABEL => self::VIDEO_TYPE_VIDEO
    ];

    /**
     * @return array
     */
    public static function getVideoTypes()
    {
        return self::$videoTypes;
    }

    /**
     * @return array
     */
    public static function getVideoTypeOptions()
    {
        return self::$videoTypeOptions;
    }
}