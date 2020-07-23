<?php
namespace MatutinoFilms\SiteBundle\EventListener;

use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\SiteBundle\Entity\Site;
use MatutinoFilms\SiteBundle\Model\SiteModel;
use MatutinoFilms\SiteBundle\Service\SiteService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpKernel\Event\FilterControllerEvent;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Class SiteListener
 * @package MatutinoFilms\SiteBundle\EventListener
 */
class SiteListener
{
    /**
     * @var SiteService|null
     */
    private $siteService = null;

    /**
     * LandingPageListener constructor.
     * @param SiteService $siteService
     */
    public function __construct(SiteService $siteService)
    {
        $this->siteService = $siteService;
    }

    /**
     * @param FilterControllerEvent $event
     */
    public function getKernelController(FilterControllerEvent $event)
    {
        $controller = $event->getController();
        if (false == is_array($controller)) {
            $controller = [$controller];
        }

        if ('MatutinoFilms\SiteBundle\Controller\SiteController' == get_class($controller[0])) {

            /** @var Request $request */
            $request = $event->getRequest();

            /** @var Session $session */
            $session = $request->getSession();

            // Test if lnading page has been triggered
            if (false == $session->has('_site')) {

                // Get site model
                /** @var Site $site */
                $site = $this->siteService->getModel();

                $request->attributes->set('_site', $site);

            } else {

                $site = $session->get('_site');
                $request->attributes->set('_site', $site);

            }

            $session->set('_site', $site);

        }

    }
}