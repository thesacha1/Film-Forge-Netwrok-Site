<?php

use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Config\Loader\LoaderInterface;

class AppKernel extends Kernel
{

    public function registerBundles()
    {
        $bundles = [
            new Symfony\Bundle\FrameworkBundle\FrameworkBundle(),
            new Symfony\Bundle\SecurityBundle\SecurityBundle(),
            new Symfony\Bundle\TwigBundle\TwigBundle(),
            new Symfony\Bundle\MonologBundle\MonologBundle(),
            new Symfony\Bundle\SwiftmailerBundle\SwiftmailerBundle(),
            new Doctrine\Bundle\DoctrineBundle\DoctrineBundle(),
            new Sensio\Bundle\FrameworkExtraBundle\SensioFrameworkExtraBundle(),
            new AntiMattr\GoogleBundle\GoogleBundle(),
            new Stof\DoctrineExtensionsBundle\StofDoctrineExtensionsBundle(),
            new JMS\DiExtraBundle\JMSDiExtraBundle(),
            new JMS\AopBundle\JMSAopBundle(),
            new VMelnik\DoctrineEncryptBundle\VMelnikDoctrineEncryptBundle(),
            new Sonata\CoreBundle\SonataCoreBundle(),
            new Sonata\BlockBundle\SonataBlockBundle(),
            new Knp\Bundle\MenuBundle\KnpMenuBundle(),
            new Sonata\AdminBundle\SonataAdminBundle(),
            new Sonata\DoctrineORMAdminBundle\SonataDoctrineORMAdminBundle(),
            new Sonata\EasyExtendsBundle\SonataEasyExtendsBundle(),
            new FOS\UserBundle\FOSUserBundle(),
            new Sonata\UserBundle\SonataUserBundle(),
            new Knp\Bundle\MarkdownBundle\KnpMarkdownBundle(),
            new Ivory\CKEditorBundle\IvoryCKEditorBundle(),
            new Sonata\FormatterBundle\SonataFormatterBundle(),
            new Vich\UploaderBundle\VichUploaderBundle(),
            new Pix\SortableBehaviorBundle\PixSortableBehaviorBundle(),
            new Symfony\Bundle\AsseticBundle\AsseticBundle(),
            new Liip\ThemeBundle\LiipThemeBundle(),
            new FOS\JsRoutingBundle\FOSJsRoutingBundle(),
            new JMS\TranslationBundle\JMSTranslationBundle(),
            new Presta\ImageBundle\PrestaImageBundle(),
            new Kayue\EssenceBundle\KayueEssenceBundle(),
            new Tmdb\SymfonyBundle\TmdbSymfonyBundle(),
            new Doctrine\Bundle\DoctrineCacheBundle\DoctrineCacheBundle(),
            new Avanzu\AdminThemeBundle\AvanzuAdminThemeBundle(),
            new Presta\SitemapBundle\PrestaSitemapBundle(),
            new SunCat\MobileDetectBundle\MobileDetectBundle(),
            # SHARED
            #new MatutinoFilms\ThemeBundle\ThemeBundle(),
            new MatutinoFilms\UserBundle\UserBundle(),
            new MatutinoFilms\ProjectBundle\ProjectBundle(),
            new MatutinoFilms\DocumentBundle\DocumentBundle(),
            # PUBLIC
            new MatutinoFilms\SiteBundle\SiteBundle(),
            # PRIVATE
            new MatutinoFilms\AdminBundle\AdminBundle(),#new MatutinoFilms\ThemeBundle\ThemeBundle(),
            new MatutinoFilms\SystemBundle\SystemBundle(),
        ];

        if (in_array($this->getEnvironment(), ['dev', 'test'], true)) {
            $bundles[] = new Symfony\Bundle\DebugBundle\DebugBundle();
            $bundles[] = new Symfony\Bundle\WebProfilerBundle\WebProfilerBundle();
            $bundles[] = new Sensio\Bundle\DistributionBundle\SensioDistributionBundle();

            if ('dev' === $this->getEnvironment()) {
                $bundles[] = new Sensio\Bundle\GeneratorBundle\SensioGeneratorBundle();
                $bundles[] = new Symfony\Bundle\WebServerBundle\WebServerBundle();
            }
        }

        return $bundles;
    }

    public function getRootDir()
    {
        return __DIR__;
    }

    public function getCacheDir()
    {
        return dirname(__DIR__).'/var/cache/'.$this->getEnvironment();
    }

    public function getLogDir()
    {
        return dirname(__DIR__).'/var/logs';
    }

    public function registerContainerConfiguration(LoaderInterface $loader)
    {
        $loader->load($this->getRootDir().'/config/config_'.$this->getEnvironment().'.yml');
    }
}
