<?php
namespace MatutinoFilms\AdminBundle\Naming;

use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\DirectoryNamerInterface;

/**
 * Class SiteLogoDirectoryNamer
 * @package MatutinoFilms\AdminBundle\Naming
 */
class SiteLogoDirectoryNamer implements DirectoryNamerInterface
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
        return $object->getSlug() . '/logo';
    }
}