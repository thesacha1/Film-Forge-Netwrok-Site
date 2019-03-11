<?php
/**
 * Created by PhpStorm.
 * User: Freelance
 * Date: 11/03/2019
 * Time: 2:14 PM
 */

namespace MatutinoFilms\SystemBundle\EventListener;
use Doctrine\ORM\EntityManager;
use Liip\ThemeBundle\ActiveTheme;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpKernel\Event\GetResponseEvent;


class ThemeListener
{
    private $container;
    public function setContainer($container)
    {
        $this->container = $container;
    }

    public function onKernelRequest(GetResponseEvent $event)
    {
        if (!$event->isMasterRequest()) {
            // don't do anything if it's not the master request
            return;
        }

        /** @var Session $session */
        $session = $this->container->get('session');

        if (true === $session->get('active-theme')) {
            return;
        }

        $host = $event->getRequest()->getHost();

        /** @var EntityManager $entityManager */
        $entityManager = $this->container->get('doctrine.orm.entity_manager');
        $site = $entityManager->getRepository('SiteBundle:Site')->findOneBy([
            ''
        ]);

        /** @var ActiveTheme $activeTheme */
        $activeTheme = $this->container->get('liip_theme.active_theme');

        if (false === in_array($theme, $activeTheme->getThemes()))
        {

        }

        var_dump($activeTheme->getThemes());exit;


        $theme = $event->getRequest()->get('theme');



        $activeTheme->setName($theme);

        $cookie = new Cookie(
            'active-theme',
            $theme,
            31536000,
            '/',
            '~',
            true,
            false
        );

    var_dump($cookie);exit;

        $response = new RedirectResponse($url);
        $response->headers->setCookie($cookie);

        return $response;



        /** @var Session $session */
        $session = $this->container->get('session');
        var_dump($session->all());
        exit;


        exit('vedado-films');
    }
}