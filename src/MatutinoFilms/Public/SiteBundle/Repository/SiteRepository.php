<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\SiteBundle\Repository;

use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Query;
use Gedmo\Sortable\Entity\Repository\SortableRepository;
use MatutinoFilms\SiteBundle\EventListener\SiteService;

/**
 * Class SiteRepository
 * Namespace MatutinoFilms\SiteBundle\Repository
 */
class SiteRepository extends SortableRepository
{

    public function getSiteInfo($url)
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('s');

        $queryBuilder->where('s.enabled = :enabled');
        $queryBuilder->andWhere('s.url = :url');
        $queryBuilder->orWhere('s.urlDev = :url');
        $queryBuilder->orWhere('s.urlStage = :url');

        $queryBuilder->setParameter('enabled', true);
        $queryBuilder->setParameter('url', $url);

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getSingleResult(Query::HYDRATE_ARRAY);

        // Return data
        return $data;
    }
}
