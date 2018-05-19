<?php
namespace MatutinoFilms\ProjectBundle\Repository;

use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;

/**
 * Class ProjectGenreRepository
 * Namespace MatutinoFilms\ProjectBundle\Repository
 */
class ProjectGenreRepository extends EntityRepository
{
    public function getEnabled()
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('g');

        // Start Criteria
        $criteria = Criteria::create();

        // Add active condition
        $criteria->where(Criteria::expr()->eq('g.enabled', true));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);

        // Add position condition
        $queryBuilder->orderBy('g.label', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }
}
