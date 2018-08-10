<?php

namespace MatutinoFilms\AdminBundle\Naming;

use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;
use Vich\UploaderBundle\Naming\Polyfill\FileExtensionTrait;

/**
 * Class SiteLogoNamer
 * @package MatutinoFilms\AdminBundle\Naming
 */
class SiteLogoNamer implements NamerInterface
{
    /**
     * @param object $object
     * @param PropertyMapping $mapping
     * @return string
     */
    public function name($object, PropertyMapping $mapping)
    {
        $file = $object->getLogoImage();
        $extension = $file->getClientOriginalExtension();

        $name = $object->getSlug() . '.' .$extension;

        return $name;
    }
}