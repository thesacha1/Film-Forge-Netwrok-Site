<?php

namespace MatutinoFilms\SystemBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SystemController extends Controller
{
    private $authorized = false;
    private $redirectUrl = null;
    private $redirectParameters = [];
    private $redirectStatus = null;

    public function checkAccess(array $roles = [], $route = null, $parameters = [], $status = 301)
    {
        $securityContext = $this->container->get('security.authorization_checker');

        if (true === $securityContext->isGranted('IS_AUTHENTICATED_REMEMBERED') && true === $securityContext->isGranted($roles)) {
            return true;
        }

        if (null === $route) {
            $route = 'site_index';
        }

        $response = $this->redirectToRoute($route, $parameters, $status);;
dump($response);exit;
        return $response;
    }


    public function checkLogin($redirectUrl = null)
    {
        $session = $this->get('session');
        $site = $session->get('_site');
        $loginEnabled = $site['loginEnabled'];

        if (false === $loginEnabled) {

            if (null === $redirectUrl) {
                $redirectUrl = 'site_index';
            }

            return $this->redirectToRoute($redirectUrl);
        }

        return true;
    }
}
