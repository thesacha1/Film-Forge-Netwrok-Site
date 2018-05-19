<?php

namespace MatutinoFilms\AdminBundle\Naming;

use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;
use Vich\UploaderBundle\Naming\Polyfill\FileExtensionTrait;

/**
 * Class ProjectPosterFileNamer
 * @package MatutinoFilms\AdminBundle\Naming
 */
class VideoImageFileNamer implements NamerInterface
{
    use FileExtensionTrait;

    /**
     * @param object $object
     * @param PropertyMapping $mapping
     * @return string
     */
    public function name($object, PropertyMapping $mapping)
    {
        $file = $mapping->getFile($object);
        $extension = $file->getClientOriginalExtension();

        $name = $object->getSlug() . '.' .$extension;

        return $name;
    }
}