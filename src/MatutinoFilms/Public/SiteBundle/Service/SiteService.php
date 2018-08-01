<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 21/07/18
 * Time: 7:19 PM
 */

namespace MatutinoFilms\SiteBundle\Service;

use Doctrine\ORM\EntityManagerInterface;
use MatutinoFilms\SiteBundle\Entity\Site;
use Symfony\Component\HttpFoundation\RequestStack;

class SiteService
{
    /**
     * @var \MatutinoFilms\SiteBundle\Entity\Site|null|object
     */
    protected $site;
    protected $host;
    protected $uri;
    protected $entityManager;

    public function __construct(RequestStack $requestStack, EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        $request = $requestStack->getCurrentRequest();

        if (null === $request) {
            return;
        }

        $this->host = $request->getHost();
        $this->uri = $request->getUri();
        $this->site = $this->entityManager->getRepository('SiteBundle:Site')->findOneBy([
            'enabled' => true,
            'url' => $this->getHost()
        ]);

        if (false === $this->site instanceof Site) {
            $this->site = $this->entityManager->getRepository('SiteBundle:Site')->findOneBy([
                'enabled' => true,
                'urlDev' => $this->getHost()
            ]);
        }

        if (false === $this->site instanceof Site) {
            $this->site = $this->entityManager->getRepository('SiteBundle:Site')->findOneBy([
                'enabled' => true,
                'urlStage' => $this->getHost()
            ]);
        }
    }

    public function getHost()
    {
        return $this->host;
    }

    public function getUri()
    {
        return $this->uri;
    }

    public function getSite()
    {
        return $this->site;
    }
}