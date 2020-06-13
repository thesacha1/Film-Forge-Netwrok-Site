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
    protected $request;
    protected $site;
    protected $host;
    protected $uri;
    protected $entityManager;
    protected $passwordRequired = false;
    protected $passwordAuthenticated = false;

    public function __construct(RequestStack $requestStack, EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        $request = $requestStack->getCurrentRequest();
        $this->request = $request;

        if (null === $request) {
            return;
        }

        $this->host = $request->getHost();
        if (true == is_null($this->host) || true == empty($this->host)) {
            $this->host = $_SERVER['HTTP_HOST'];
        }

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

        if (true === $this->site->getPasswordEnabled()) {
            $this->passwordRequired = true;
            $this->passwordAuthenticated = $request->getSession()->has($this->site->getSalt());
        }

    }

    /**
     * @return Site|object|null
     */
    public function getModel()
    {
        return $this->site;
    }

    public function maintenanceEnabled()
    {
        return $this->site->getMaintenanceMode();
    }

    public function checkPassword($password)
    {
        $salted = $password.'{'.$this->getSite()->getSalt().'}';
        $encoded = sha1($salted);

        if (true === ($this->getSite()->getPassword() === $encoded)) {
            $this->request->getSession()->set($this->getSite()->getSalt(), true);
            $this->passwordAuthenticated = true;
            return true;
        }

        return false;
    }

    public function clearPassword()
    {
        $this->request->getSession()->remove($this->getSite()->getSalt());
        return true;
    }

    public function requiresPassword()
    {
        return $this->passwordRequired;
    }

    public function passwordAuthenticated()
    {
        return $this->passwordAuthenticated;
    }

    public function getHost()
    {
        return $this->host;
    }

    public function getUri()
    {
        return $this->uri;
    }

    /**
     * @return Site|object|null
     */
    public function getSite()
    {
        return $this->site;
    }
}