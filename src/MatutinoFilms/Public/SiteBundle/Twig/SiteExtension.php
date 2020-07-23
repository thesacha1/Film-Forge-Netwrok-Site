<?php
namespace MatutinoFilms\SiteBundle\Twig;

use MatutinoFilms\SiteBundle\Entity\Site;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Class SiteExtension
 * @package MatutinoFilms\SiteBundle\Twig
 */
class SiteExtension extends \Twig_Extension
{
    /**
     * @var Site
     */
    private $site;

    public function __construct(RequestStack $request)
    {
        $request = $request->getCurrentRequest();

        if (null === $request) {
            return;
        }

        $this->site = $request->get('_site');
    }

    public function getFunctions()
    {
        return array(
            new \Twig_SimpleFunction('site_logo', [$this, 'getLogo']),
            new \Twig_SimpleFunction('site_asset', [$this, 'getAsset']),
            new \Twig_SimpleFunction('site_header_images', [$this, 'getHeaderImages']),
        );
    }

    /**
     * @return mixed
     */
    public function getLogo()
    {
        return $this->site->getLogo();
    }

    public function getAsset($type)
    {
        $basePath = 'img/site/' . $this->site->getSlug() . '/';

        switch($type)
        {
            case 'logo':
                return $basePath . $this->site->getLogo();
                break;
        }
    }

    /**
     * @return \ArrayIterator|\Traversable
     * @throws \Exception
     */
    public function getHeaderImages()
    {
        return $this->site->getHeaderImages();
    }
}