<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\DocumentBundle\Repository;

use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\UserBundle\Entity\User;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;

/**
 * Class DocumentRepository
 * Namespace MatutinoFilms\DocumentBundle\Repository
 */
class DocumentRepository extends EntityRepository
{
    public function getProjectDocumentsForUser(Project $project, User $user)
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('d');

        // Start Criteria
        $criteria = Criteria::create();

        // Add active condition
        $criteria->where(Criteria::expr()->eq('d.active', true));

        // Add project condition
        $criteria->where(Criteria::expr()->eq('d.users.id', $user));

        // Add user condition
        $criteria->where(Criteria::expr()->eq('d.project', $project));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);

        // Add position condition
        $queryBuilder->orderBy('d.created', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }

    /**
     * @param Project $project
     * @return mixed
     * @throws Query\QueryException
     */
    public function getProjectDocuments(Project $project)
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('d');

        // Start Criteria
        $criteria = Criteria::create();

        // Add active condition
        $criteria->where(Criteria::expr()->eq('d.active', true));

        // Add user condition
        $criteria->where(Criteria::expr()->eq('d.project', $project));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);

        // Add position condition
        $queryBuilder->orderBy('d.created', 'ASC');

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_OBJECT);

        // Return data
        return $data;
    }
}
