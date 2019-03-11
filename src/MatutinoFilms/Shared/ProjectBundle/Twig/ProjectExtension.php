<?php
namespace MatutinoFilms\ProjectBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;

class ProjectExtension extends \Twig_Extension
{
    /*
    public function getFilters()
    {
        return array(
            new \Twig_SimpleFilter('get_director_name', array($this, 'getDirectorName')),
        );
    }
*/

    /**
     * @var EntityManagerInterface|null
     */
    private $entityManager = null;

    /**
     * ProjectExtension constructor.
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * @return array
     */
    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('get_director_name', array($this, 'getDirectorName')),
        );
    }

    /**
     * @param $username
     * @return string
     */
    public function getDirectorName($id)
    {
        if (null === $id) {
            return 'TBA';
        }

        $user = $this->entityManager->getRepository('UserBundle:User')->find($id);
        return $user->getFirstname() . ' ' . $user->getLastname();
    }

    /**
     * @return string
     */
    public function getName()
    {
        return 'project_extension';
    }
}