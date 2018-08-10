<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 21/07/18
 * Time: 4:55 PM
 */

namespace MatutinoFilms\SiteBundle\EventListener;

use Doctrine\Common\Persistence\ManagerRegistry;
use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\UserBundle\Entity\User;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Presta\SitemapBundle\Event\SitemapPopulateEvent;
use Presta\SitemapBundle\Service\UrlContainerInterface;
use Presta\SitemapBundle\Sitemap\Url\UrlConcrete;

class SitemapSubscriber implements EventSubscriberInterface
{
    /**
     * @var UrlGeneratorInterface
     */
    private $urlGenerator;

    /**
     * @var ManagerRegistry
     */
    private $doctrine;

    /**
     * @param UrlGeneratorInterface $urlGenerator
     * @param ManagerRegistry       $doctrine
     */
    public function __construct(UrlGeneratorInterface $urlGenerator, ManagerRegistry $doctrine)
    {
        $this->urlGenerator = $urlGenerator;
        $this->doctrine = $doctrine;
    }

    /**
     * @inheritdoc
     */
    public static function getSubscribedEvents()
    {
        return [
            SitemapPopulateEvent::ON_SITEMAP_POPULATE => 'populate',
        ];
    }

    /**
     * @param SitemapPopulateEvent $event
     */
    public function populate(SitemapPopulateEvent $event)
    {
        $this->registerProjectsFeatured($event->getUrlContainer());
        $this->registerProjects($event->getUrlContainer());
        $this->registerPeople($event->getUrlContainer());
    }

    public function registerPeople(UrlContainerInterface $urls)
    {
        $people = $this->doctrine->getRepository(User::class)->findBy([
            'enabled' => true,
            'searchEngineVisible' => true
        ]);

        foreach ($people as $person) {
            $urls->addUrl(
                new UrlConcrete(
                    $this->urlGenerator->generate(
                        'people_item',
                        [
                            'username' => $person->getUsername()
                        ],
                        UrlGeneratorInterface::ABSOLUTE_URL
                    )
                ),
                'crew'
            );
        }
    }

    /**
     * @param UrlContainerInterface $urls
     */
    public function registerProjectsFeatured(UrlContainerInterface $urls)
    {
        $projects = $this->doctrine->getRepository(Project::class)->findBy([
            'private' => false,
            'enabled' => true,
            'feature' => true,
            'archived' => false
        ]);

        foreach ($projects as $project) {
            $urls->addUrl(
                new UrlConcrete(
                    $this->urlGenerator->generate(
                        'project_item',
                        [
                            'slug' => $project->getSlug()
                        ],
                        UrlGeneratorInterface::ABSOLUTE_URL
                    )
                ),
                'featured'
            );
        }
    }

    /**
     * @param UrlContainerInterface $urls
     */
    public function registerProjects(UrlContainerInterface $urls)
    {
        $projects = $this->doctrine->getRepository(Project::class)->findBy([
            'private' => false,
            'enabled' => true,
            'archived' => false
        ]);

        foreach ($projects as $project) {
            $urls->addUrl(
                new UrlConcrete(
                    $this->urlGenerator->generate(
                        'project_item',
                        [
                            'slug' => $project->getSlug()
                        ],
                        UrlGeneratorInterface::ABSOLUTE_URL
                    )
                ),
                'projects'
            );
        }
    }
}