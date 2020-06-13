<?php
namespace MatutinoFilms\DocumentBundle\MetaData;

use Symfony\Component\HttpFoundation\File\File;

/**
 * Class DocumentMimeTypeMetaData
 * @package MatutinoFilms\DocumentBundle\MetaData
 */
class DocumentMimeTypeMetaData
{
    const MIME_TYPE_PDF = 'application/pdf';
    const MIME_TYPE_EPUB = 'application/epub+zip';
    const MIME_TYPE_CSV = 'text/csv';
    const MIME_TYPE_ZIP = 'application/zip';
    const MIME_TYPE_TAR = 'application/x-tar';
    const MIME_TYPE_JPG = 'image/jpg';
    const MIME_TYPE_JPEG = 'image/jpeg';
    const MIME_TYPE_PJPEG = 'image/pjpeg';
    const MIME_TYPE_PNG = 'image/png';
    const MIME_TYPE_GIF = 'image/gif';
    const MIME_TYPE_PLAIN = 'text/plain';
    const MIME_TYPE_DOC = 'application/msword';
    const MIME_TYPE_DOCX = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document	';
    const MIME_TYPE_XLS = 'application/vnd.ms-excel';
    const MIME_TYPE_XLSM = 'application/vnd.ms-excel.sheet.macroenabled.12';
    const MIME_TYPE_7Z = 'application/x-7z-compressed';
    const MIME_TYPE_TIFF = 'image/tiff';

    public static $mimeTypes = [
        self::MIME_TYPE_PDF => 'pdf',
        self::MIME_TYPE_EPUB => 'epub',
        self::MIME_TYPE_CSV => 'csv',
        self::MIME_TYPE_ZIP => 'zip',
        self::MIME_TYPE_TAR => 'tar',
        self::MIME_TYPE_JPG => 'jpg',
        self::MIME_TYPE_JPEG => 'jpeg',
        self::MIME_TYPE_PJPEG => 'pjpeg',
        self::MIME_TYPE_PNG => 'png',
        self::MIME_TYPE_GIF => 'gif',
        self::MIME_TYPE_PLAIN => 'txt',
        self::MIME_TYPE_DOC => 'doc',
        self::MIME_TYPE_DOCX => 'docx',
        self::MIME_TYPE_XLS => 'xls',
        self::MIME_TYPE_XLSM => 'xlsm',
        self::MIME_TYPE_7Z => '7z',
        self::MIME_TYPE_TIFF => 'tiff',
    ];

    public static $mimeIcons = [
        'pdf' => 'pdf',
        'epub' => 'pdf',
        'csv' => 'excel',
        'xls' => 'excel',
        'xlsm' => 'excel',
        'zip' => 'zip',
        'tar' => 'zip',
        '7z' => 'zip',
        'jpg' => 'image',
        'jpeg' => 'image',
        'pjpeg' => 'image',
        'png' => 'image',
        'gif' => 'image',
        'tiff' => 'image',
        'txt' => 'word',
        'doc' => 'word',
        'docx' => 'word',
        'unknown' => 'file'
    ];

    public static function getMimeIcon($fileType)
    {
        $mimeIcon = self::$mimeIcons[$fileType];

        return $mimeIcon;
    }

    public static function getFileType(File $file)
    {
        $mimeType = $file->getMimeType();

        if (false === array_key_exists($mimeType, self::$mimeTypes)) {
            return 'unknown';
        }

        $fileType = self::$mimeTypes[$mimeType];

        return $fileType;
    }
}