<?php

namespace MatutinoFilms\UserBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PeopleController extends Controller
{
    /**
     * Displays the full cast or crew for a project
     * @Route("/person/{username}", name="people_item")
     * @Template(template="views/people/item.html.twig")
     */
    public function itemAction($username)
    {
        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        $user = $entityManager
            ->getRepository('UserBundle:User')
            ->findOneBy([
                'username' => $username
            ]);

        /*$projects = $entityManager
            ->getRepository('ProjectBundle:Project')
            ->getProjects([
                'enabled' => true,
                'private' => false,
                'active' => true
            ]);*/

        $projects = $user->getProjects();

        return [
            'user' => $user,
            'projects' => $projects
        ];
    }
}
