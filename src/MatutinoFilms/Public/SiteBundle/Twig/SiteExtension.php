<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 11/11/17
 * Time: 10:25 AM
 */

namespace MatutinoFilms\SiteBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\Session;
use VMelnik\DoctrineEncryptBundle\Encryptors\AES256Encryptor;

class SiteExtension extends \Twig_Extension
{
    private $site;

    public function __construct(Session $session, EntityManagerInterface $entityManager,  $sessionKey = null)
    {
        $encyptor = new AES256Encryptor($sessionKey);

        if (false === $session->has('_site')) {

            $site = $entityManager->getRepository('SiteBundle:Site')->getSiteInfo();
            $this->site = $site;

            $site = $encyptor->encrypt(json_encode($site));
            $session->set('_site', $site);
        } else {
            $site = $session->get('_site');
            $site = $encyptor->decrypt($site);
            $this->site = json_decode($site, true);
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

    public function getValue($key)
    {
        return $this->site[$key];
    }
}