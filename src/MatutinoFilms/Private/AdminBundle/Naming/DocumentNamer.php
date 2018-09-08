<?php

namespace MatutinoFilms\AdminBundle\Naming;

use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;
use Vich\UploaderBundle\Naming\Polyfill\FileExtensionTrait;

/**
 * Class DocumentNamer
 * @package MatutinoFilms\AdminBundle\Naming
 */
class DocumentNamer implements NamerInterface
{
    use FileExtensionTrait;

    /**
     * @param object $object
     * @param PropertyMapping $mapping
     * @return string
     */
    public function name($object, PropertyMapping $mapping)
    {
        /*$file = $mapping->getFile($object);
        var_dump($file);exit;*/

        $name = $object->getProject()->getSlug() . '_' . $object->getType()->getSlug() . '_v' . str_replace('.', '_', $object->getVersion()) . '_' . $object->getCreated()->format('Y-m-d') . '.' . $object->getFileType();

        return $name;
    }
}