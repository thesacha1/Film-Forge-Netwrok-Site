<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 11/11/17
 * Time: 10:07 PM
 */

namespace MatutinoFilms\AdminBundle\Naming;


use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\DirectoryNamerInterface;

class DocumentDirectoryNamer implements DirectoryNamerInterface
{

    /**
     * Creates a directory name for the file being uploaded.
     *
     * @param object $object The object the upload is attached to
     * @param PropertyMapping $mapping The mapping to use to manipulate the given object
     *
     * @return string The directory name
     */
    public function directoryName($object, PropertyMapping $mapping)
    {
        return $object->getProject()->getSlug();
    }
}