<?php

namespace MatutinoFilms\AdminBundle\Naming;

use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;
use Vich\UploaderBundle\Naming\Polyfill\FileExtensionTrait;

/**
 * Class MicrositeNamer
 * @package MatutinoFilms\AdminBundle\Naming
 */
class MicrositeFileNamer implements NamerInterface
{
    use FileExtensionTrait;

    const EXT_HTML = 'html';
    const EXT_CSS = 'css';
    const EXT_TWIG = 'twig';
    const EXT_PNG = 'png';
    const EXT_JPG = 'jpg';
    const EXT_JPEG = 'jpeg';

    /**
     * @param object $object
     * @param PropertyMapping $mapping
     * @return string
     */
    public function name($object, PropertyMapping $mapping)
    {
        $file = $mapping->getFile($object);
        $extension = $file->getClientOriginalExtension();

        switch($extension) {
            case self::EXT_CSS:
                $extension = '.' . self::EXT_CSS;
                break;
            case self::EXT_HTML:
            case self::EXT_TWIG:
            case self::EXT_HTML . '.' . self::EXT_TWIG:
            $extension = '.' . self::EXT_HTML . '.' . self::EXT_TWIG;
                break;
            case self::EXT_PNG:
                $extension = '.' . self::EXT_PNG;
                break;
            case self::EXT_JPG:
            case self::EXT_JPEG:
            $extension = '.' . self::EXT_JPG;
                break;
        }

        $name = $object->getSlug() . $extension;

        return $name;
    }
}