<?php

namespace MatutinoFilms\SiteBundle\Controller;

use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\ProjectBundle\Entity\ProjectPartner;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SiteController extends Controller
{
    /**
     * @Route(
     *     "/protected/login",
     *     name="site_protected_login"
     * )
     */
    public function protectedLoginAction(Request $request)
    {
        $site = $this->get('mf.site.service.site');

        if (false === $site->checkPassword($request->request->get('password'))) {
            $this->get('session')->getFlashBag()->add('error', 'Invalid Password');
        }

        return $this->redirectToRoute('site_index');
    }
    /**
     * @Route(
     *     "/protected/logout",
     *     name="site_protected_logout"
     * )
     */
    public function protectedLogoutAction(Request $request)
    {
        $site = $this->get('mf.site.service.site');

        $site->clearPassword();

        return $this->redirectToRoute('site_index');

    }

    /**
     * @Route(
     *     "/",
     *     name="site_index",
     *     options={
     *          "sitemap" = true,
     *          "section" = "site"
     *     }
     * )
     * @Route(
     *     "/home",
     *     name="site_home"
     * )
     * @Template(
     *     template="views/site/index.html.twig"
     * )
     */
    public function indexAction(Request $request)
    {
       /* try {*/
            $entityManager = $this->getDoctrine()->getManager();

            $projects = $entityManager
                ->getRepository('ProjectBundle:Project')
                ->getProjects([
                    'private' => false,
                    'archived' => false,
                    'enabled' => true,
                    'feature' => true
                ]);

            $partners = [];
            $partnerObjects = $entityManager->getRepository('ProjectBundle:ProjectPartner')->findBy([
                'enabled' => true
            ]);
            /** @var ProjectPartner $partner */
            foreach ($partnerObjects as $partner) {
                if (false === array_key_exists($partner->getSlug(), $partners)) {
                    $partners[$partner->getSlug()] = $partner;
                }
            }

            $filterIds = [];

            /** @var Project $project */
            foreach($projects as $project) {
                /*if ($project->getPartners()->count() > 0) {
                    /** @var ProjectPartner $partner */
                    /*foreach ($project->getPartners() as $partner) {
                        if (false === array_key_exists($partner->getSlug(), $partners)) {
                            $partners[$partner->getSlug()] = $partner;
                        }
                    }

                }*/
                foreach($project->getDetailIds('status') as $id) {
                    $filterIds[$id] = $id;

                }
            }

            array_unique($filterIds);
            ksort($filterIds);

    //         $object = $entityManager
    //             ->getRepository('ProjectBundle:Project:ProjectStatus')
    //             ->findOneBy([
    //                 'slug' => $slug
    //             ]);

            $filters = $entityManager
                ->getRepository('ProjectBundle:ProjectStatus')
                ->findBy([
                    'enabled' => true
                ]);


            /*$site = $this->get('mf.site.service.site');
            if (true === $site->getSite()->getPasswordEnabled()) {
                exit('password required');
            }*/


/*            $network = $entityManager->getRepository('SiteBundle:Network')->find(1);

            $site = $this->get('mf.site.service.site');
            $host = $request->getHost();
            if ($site->getHost() !== $network->getDefaultSite()->getUrl()) {
                return $this->redirect($network->getDefaultSite()->getUrl());
            }*/

            $projectsFeatured = $entityManager
                ->getRepository('ProjectBundle:Project')
                ->getProjects([
                    'feature' => true,
                    'private' => false,
                    'archived' => false,
                    'enabled' => true,
                ]);

            return [
                'partners' => $partners,
                'projects' => $projects,
                'featured' => $projectsFeatured,
                'filters' => $filters,
                'filter_ids' => $filterIds,
            ];
       /* } catch (\Exception $e) {
            throw new NotFoundHttpException($e->getMessage());
        }*/
    }

    /**
     * @Route(
     *     "/contact-us",
     *     name="site_contact_us"
     * )
     * @Template(
     *     template="views/site/contact.html.twig"
     * )
     */
    public function contactAction(Request $request)
    {
        $entityManager = $this->getDoctrine()->getManager();

        return [];
    }

    /**
     * @Route(
     *     "/about",
     *     name="site_about"
     * )
     * @Template(
     *     template="views/site/about.html.twig"
     * )
     */
    public function aboutAction(Request $request)
    {
        $entityManager = $this->getDoctrine()->getManager();

        return [];
    }

    /**
     * @Route(
     *     "/privacy-policy",
     *     name="site_privacy_policy"
     * )
     * @Template(
     *     template="views/site/privacy-policy.html.twig"
     * )
     */
    public function privacyPolicyAction()
    {
        $entityManager = $this->getDoctrine()->getManager();

        $network = $entityManager->getRepository('SiteBundle:Network')->find(1);
        $site = $this->get('mf.site.service.site');

        $privacyPolicy = $network->getPrivacyPolicy();
        $privacyPolicy = str_replace('%siteTitle%', $site->getSite()->getTitle(), $privacyPolicy);
        $privacyPolicy = str_replace('%siteEmail%', $site->getSite()->getEmail(), $privacyPolicy);
        $privacyPolicy = str_replace('%siteUrl%', $site->getSite()->getUrl(), $privacyPolicy);

        return [
            'data' => $privacyPolicy
        ];
    }
}