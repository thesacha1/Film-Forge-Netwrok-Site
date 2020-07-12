<?php
namespace MatutinoFilms\UserBundle\MetaData;

class VideoTypeMetaData
{
    const VIDEO_TYPE_IMAGE_LABEL = 'Image';
    const VIDEO_TYPE_IMAGE = 'image';

    const VIDEO_TYPE_MP4_LABEL = 'MP4';
    const VIDEO_TYPE_MP4 = 'mp4';

    const VIDEO_TYPE_VIMEO_LABEL = 'Vimeo';
    const VIDEO_TYPE_VIMEO = 'vimeo';

    const VIDEO_TYPE_YOUTUBE_LABEL = 'YouTube';
    const VIDEO_TYPE_YOUTUBE = 'youtube';

    const VIDEO_TYPE_IMDB_LABEL = 'IMDB';
    const VIDEO_TYPE_IMDB = 'imdb';

    const VIDEO_TYPE_VIDEO_LABEL = 'Video';
    const VIDEO_TYPE_VIDEO = 'video';

    public static $videoTypes = [
        self::VIDEO_TYPE_IMAGE => self::VIDEO_TYPE_IMAGE_LABEL,
        self::VIDEO_TYPE_VIDEO => self::VIDEO_TYPE_VIDEO_LABEL,
        #self::VIDEO_TYPE_MP4 => self::VIDEO_TYPE_MP4_LABEL,
        #self::VIDEO_TYPE_VIMEO => self::VIDEO_TYPE_VIMEO_LABEL,
        #self::VIDEO_TYPE_YOUTUBE => self::VIDEO_TYPE_YOUTUBE_LABEL,
        #self::VIDEO_TYPE_IMDB => self::VIDEO_TYPE_IMDB_LABEL,
    ];

    public static $videoTypeOptions = [
        self::VIDEO_TYPE_IMAGE_LABEL => self::VIDEO_TYPE_IMAGE,
        self::VIDEO_TYPE_VIDEO_LABEL => self::VIDEO_TYPE_VIDEO,
      #  self::VIDEO_TYPE_MP4_LABEL => self::VIDEO_TYPE_MP4,
      #  self::VIDEO_TYPE_VIMEO_LABEL => self::VIDEO_TYPE_VIMEO,
      #  self::VIDEO_TYPE_YOUTUBE_LABEL => self::VIDEO_TYPE_YOUTUBE,
      #  self::VIDEO_TYPE_IMDB_LABEL => self::VIDEO_TYPE_IMDB,
    ];

    public static function getVideoTypes()
    {
        return self::$videoTypes;
    }

    public static function getVideoTypeOptions()
    {
        return self::$videoTypeOptions;
    }
}