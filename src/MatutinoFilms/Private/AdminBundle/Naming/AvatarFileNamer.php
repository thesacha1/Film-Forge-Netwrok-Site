<?php

namespace MatutinoFilms\AdminBundle\Naming;

use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;
use Vich\UploaderBundle\Naming\Polyfill\FileExtensionTrait;

/**
 * Class AvatarFileNamer
 * @package MatutinoFilms\AdminBundle\Naming
 */
class AvatarFileNamer implements NamerInterface
{
    /**
     * @param object $object
     * @param PropertyMapping $mapping
     * @return string
     */
    public function name($object)
    {
        $file = $object->getAvatar();
        $extension = $file->getClientOriginalExtension();

        $name = $object->getSlug() . '.' .$extension;

        return $name;
    }
}