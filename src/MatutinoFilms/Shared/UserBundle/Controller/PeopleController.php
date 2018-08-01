<?php

namespace MatutinoFilms\UserBundle\Controller;

use MatutinoFilms\UserBundle\Entity\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PeopleController extends Controller
{
    /**
     * @Route(
     *     "/person/{username}",
     *     name="people_item"
     * )
     * @Template(
     *     template="views/people/item.html.twig"
     * )
     */
    public function itemAction($username)
    {
        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        $user = $entityManager
            ->getRepository('UserBundle:User')
            ->findOneBy([
                'username' => $username,
                'profileEnabled' => true
            ]);

        $videos = $entityManager->getRepository('UserBundle:Video')->getEnabledVideos($user);

        if (false === $user instanceof User) {
            throw new NotFoundHttpException('Cannot find person');
        }


        $projects = $user->getProjects();


        return [
            'user' => $user,
            'projects' => $projects,
            'videos' => $videos
        ];
    }

}
