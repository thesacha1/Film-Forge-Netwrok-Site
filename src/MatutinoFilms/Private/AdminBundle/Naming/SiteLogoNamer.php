<?php
namespace MatutinoFilms\AdminBundle\Naming;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\PropertyMapping;
use Vich\UploaderBundle\Naming\NamerInterface;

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
        /** @var UploadedFile $file */
        $file = $object->getLogoImage();
        $extension = $file->getClientOriginalExtension();

        // Set name
        $name = $object->getSlug() . '.' .$extension;

        return $name;
    }
}