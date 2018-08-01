<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\ProjectBundle\Repository;

use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;
use JMS\DiExtraBundle\Annotation as DI;
use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\SiteBundle\Entity\Site;
use MatutinoFilms\SiteBundle\Service\SiteService;

/**
 * Class ProjectRepository
 * Namespace MatutinoFilms\ProjectBundle\Repository
 */
class ProjectRepository extends EntityRepository
{
    /**
     * @var SiteService
     */
    private $siteService;

    /**
     * @var Site
     */
    private $site;

    /**
     * @DI\InjectParams({
     *     "siteService" = @DI\Inject("mf.site.service.site"),
     * })
     */
    public function setSiteService(SiteService $siteService)
    {
        $this->siteService = $siteService;
        $this->site = $siteService->getSite();
    }



    /**
     * @param array $parameters
     * @param string $order
     * @param string $orderDir
     * @return array
     * @throws Query\QueryException
     */
    public function getProjects(array $parameters = [], $order = 'position', $orderDir = 'ASC')
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('p');

        // Add sites join condition
        $queryBuilder->innerJoin('p.sites', 's');
        $queryBuilder->where(
            $queryBuilder->expr()->eq('s.id', $this->site->getId())
        );

        // Check if parameters have been set
        if (0 < count($parameters)) {

            // Start Criteria
            $criteria = Criteria::create();

            // Loop parameters and add criteria
            $count = 0;
            foreach ($parameters as $key => $value) {
                if ($count == 0) {
                    $criteria->where(Criteria::expr()->eq('p.' . $key, $value));
                } else {
                    $criteria->andWhere(Criteria::expr()->eq('p.' . $key, $value));
                }
                $count++;
            }

            // Add criteria to Query Builder
            $queryBuilder->addCriteria($criteria);
        }

        // Add position condition
        $queryBuilder->orderBy('p.' . $order, $orderDir);

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }

    /**
     * @param array $audiences
     * @return array
     */
    public function getProjectsByAudiences(array $audiences = [])
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('p');

        // Add sites join condition
        $queryBuilder->innerJoin('p.sites', 's');
        $queryBuilder->where(
            $queryBuilder->expr()->eq('s.id', $this->site->getId())
        );

        // Check if parameters have been set
        if (0 < count($audiences)) {

            // Start Criteria
            $criteria = Criteria::create();

            // Loop parameters and add criteria
            foreach ($audiences as $key => $value) {
                $criteria->where(Criteria::expr()->eq('p.' . $key, $value));
            }

            // Add criteria to Query Builder
            $queryBuilder->addCriteria($criteria);
        }

        // Add position condition
        $queryBuilder->orderBy('p.position', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }

    /**
     * @param array $parameters
     * @return mixed
     * @throws Query\QueryException
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function getProject(array $parameters = [])
    {
        try {
            // Create query builder
            $queryBuilder = $this->createQueryBuilder('p');

            // Add sites join condition
            $queryBuilder->innerJoin('p.sites', 's');
            $queryBuilder->where(
                $queryBuilder->expr()->eq('s.id', $this->site->getId())
            );

            // Check if parameters have been set
            if (0 < count($parameters)) {

                // Start Criteria
                $criteria = Criteria::create();

                // Loop parameters and add criteria
                foreach ($parameters as $key => $value) {
                    $criteria->where(Criteria::expr()->eq('p.' . $key, $value));
                }

                // Add criteria to Query Builder
                $queryBuilder->addCriteria($criteria);
            }

            // Create Query
            $query = $queryBuilder->getQuery();

            // Get object list
            $data = $query->getSingleResult(Query::HYDRATE_OBJECT);

            // Return data
            return $data;
        } catch (\Exception $e) {
            return null;
        }
    }


    public function getActive()
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('m');

        // Start Criteria
        $criteria = Criteria::create();

        // Add active condition
        $criteria->where(Criteria::expr()->eq('m.active', true));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);

        // Add position condition
        $queryBuilder->orderBy('m.position', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }

    public function getPublicEnabled()
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('p');

        // Add sites join condition
        $queryBuilder->innerJoin('p.sites', 's');
        $queryBuilder->where(
            $queryBuilder->expr()->eq('s.id', $this->site->getId())
        );

        // Start Criteria
        $criteria = Criteria::create();

        // Add private condition
        $criteria->where(Criteria::expr()->eq('p.private', false));

        // Add enabled condition
        $criteria->where(Criteria::expr()->eq('p.enabled', true));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);

        // Add position condition
        $queryBuilder->orderBy('p.position', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }

    public function getPublicEnabledFeatured()
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('p');

        // Add sites join condition
        $queryBuilder->innerJoin('p.sites', 's');
        $queryBuilder->where(
            $queryBuilder->expr()->eq('s.id', $this->site->getId())
        );

        // Start Criteria
        $criteria = Criteria::create();

        // Add private condition
        $criteria->where(Criteria::expr()->eq('p.private', false));

        // Add enabled condition
        $criteria->where(Criteria::expr()->eq('p.enabled', true));

        // Add feature condition
        $criteria->where(Criteria::expr()->eq('p.feature', true));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);

        // Add position condition
        $queryBuilder->orderBy('p.position', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }
}
