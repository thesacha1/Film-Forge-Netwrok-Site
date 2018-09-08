<?php
namespace MatutinoFilms\ProjectBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use MatutinoFilms\ProjectBundle\Entity\Project;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;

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
     * @var null|TokenStorage
     */
    private $tokenStorage = null;

    /**
     * ProjectExtension constructor.
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(EntityManagerInterface $entityManager, TokenStorage $tokenStorage)
    {
        $this->entityManager = $entityManager;
        $this->tokenStorage = $tokenStorage;
    }

    /**
     * @return array
     */
    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('get_director_name', array($this, 'getDirectorName')),
            new \Twig_SimpleFunction('user_has_project_document', array($this, 'getUserHasProjectDocument')),
        );
    }

    public function getUserHasProjectDocument(Project $project)
    {
        $user = $this->tokenStorage->getToken()->getUser();

        if (0 === $project->getDocuments()->count()) {
            return false;
        }

        $documents = $project->getDocuments()->filter(
            function($entry) use ($project, $user) {
                if ($entry->getProject()->getSlug() == $project->getSlug()) {
                    return ($entry->getUsers()->contains($user));
                } else {
                    return false;
                }
            }
        );

        return (0 < count($documents));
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