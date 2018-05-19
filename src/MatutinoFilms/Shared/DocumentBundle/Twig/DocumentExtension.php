<?php
namespace MatutinoFilms\DocumentBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use MatutinoFilms\DocumentBundle\MetaData\VideoTypeMetaData;

class DocumentExtension extends \Twig_Extension
{
    public function getFilters()
    {
        return array(
            new \Twig_SimpleFilter('mime_type_icon', array($this, 'getMimeTypeIcon')),
        );
    }

    /**
     * @return array
     */
    /*
    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('get_director_name', array($this, 'getDirectorName')),
        );
    }
*/
    /**
     * @param $value
     * @return mixed
     */
    public function getMimeTypeIcon($value)
    {
        return VideoTypeMetaData::getMimeIcon($value);
    }

    /**
     * @return string
     */
    public function getName()
    {
        return 'project_extension';
    }
}