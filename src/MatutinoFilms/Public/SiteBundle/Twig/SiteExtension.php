<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 11/11/17
 * Time: 10:25 AM
 */

namespace MatutinoFilms\SiteBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use MatutinoFilms\SiteBundle\Entity\Site;
use MatutinoFilms\SiteBundle\Service\SiteService;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use VMelnik\DoctrineEncryptBundle\Encryptors\AES256Encryptor;

class SiteExtension extends \Twig_Extension
{
    private $site;

    public function __construct(RequestStack $request, Session $session, SiteService $siteService,  $sessionKey = null)
    {
        $request = $request->getCurrentRequest();

        if (null === $request) {
            return;
        }

        $host = $request->getHost();

        if (false === strpos($request->getUri(), 'admin')) {

            $this->site = $siteService->getSite();

            /*$encryptor = new AES256Encryptor($sessionKey);

            if (false === $session->has('_site')) {

                $site = $entityManager->getRepository('SiteBundle:Site')->getSiteInfo($host);

                if (null === $site instanceof Site) {
                    throw new NotFoundHttpException('Config not found');
                }

                $this->site = $site;

                $site = $encryptor->encrypt(json_encode($site));
                $session->set('_site', $site);
            } else {
                $site = $session->get('_site');
                $site = $encryptor->decrypt($site);
                $this->site = json_decode($site, true);
            }*/
        }
    }

    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('site_feature_enabled', [$this, 'getFeatureEnabled']),
            new \Twig_SimpleFunction('site_value', [$this, 'getValue'], ['is_safe' => ['html']]),
        );
    }

    public function getFeatureEnabled($key)
    {
        return $this->site[$key . 'Enabled'];
    }

    /**

     */

    public function getValue($key)
    {
        switch ($key)
        {
            case 'slug':
                return $this->site->getSlug();
                break;
            case 'title':
                return $this->site->getTitle();
                break;
            case 'welcome':
                return $this->site->getWelcome();
                break;
            case 'about':
                return $this->site->getAbout();
                break;
            case 'address':
                return $this->site->getAddress();
                break;
            case 'email':
                return $this->site->getEmail();
                break;
            case 'appearin':
                return $this->site->getAppearIn();
                break;
            case 'twitter':
                return $this->site->getTwitter();
                break;
            case 'facebook':
                return $this->site->getFacebook();
                break;
            case 'imdbType':
                return $this->site->getImdbType();
                break;
            case 'imdb':
                return $this->site->getImdb();
                break;
        }
        return $this->site[$key];
    }
}