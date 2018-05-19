<?php

namespace MatutinoFilms\SiteBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;

class SiteController extends Controller
{

    /**
     * @Route("/", name="site_index")
     * @Template(template="views/site/index.html.twig")
     */
    public function indexAction(Request $request)
    {
        $entityManager = $this->getDoctrine()->getManager();

        $projects = $entityManager
            ->getRepository('ProjectBundle:Project')
            ->getProjects([
                'feature' => true,
                'private' => false,
                'archived' => false,
                'enabled' => true,
            ]);

        return [
            'projects' => $projects,
            'featured' => $projects
        ];
    }

    /**
     * @Route("/contact", name="site_contact")
     * @Template(template="site/contact.html.twig")
     */
    public function contactAction(Request $request)
    {
        $entityManager = $this->getDoctrine()->getManager();

        return [];
    }

    /**
     * @Route("/about", name="site_about")
     * @Template(template="site/about.html.twig")
     */
    public function aboutAction(Request $request)
    {
        $entityManager = $this->getDoctrine()->getManager();

        return [];
    }
}