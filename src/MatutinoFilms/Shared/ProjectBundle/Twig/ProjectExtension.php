<?php
namespace MatutinoFilms\ProjectBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use MatutinoFilms\ProjectBundle\Entity\Project;

class ProjectExtension extends \Twig_Extension
{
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
            new \Twig_SimpleFunction('project_video_type', array($this, 'getVideoType')),
        );
    }

    /**
     * @param $id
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
     * @param Project $project
     * @return string
     */
    public function getVideoType(Project $project)
    {
        return $project->getVideoType();
    }

    /**
     * @return string
     */
    public function getName()
    {
        return 'project_extension';
    }
}