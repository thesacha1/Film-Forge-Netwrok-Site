<?php
namespace MatutinoFilms\SiteBundle\EventListener;

use Symfony\Component\HttpKernel\Event\GetResponseEvent;

/**
 * Class LandingPageListener
 * @package MatutinoFilms\SiteBundle\EventListener
 */
class LandingPageListener
{
    public function getKernelRequest(GetResponseEvent $event)
    {
        exit('test');
    }
}