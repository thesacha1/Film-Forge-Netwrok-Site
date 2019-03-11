<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\SystemBundle\Repository;

use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;
use JMS\DiExtraBundle\Annotation as DI;
use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\SiteBundle\Entity\Site;
use MatutinoFilms\SiteBundle\Service\SiteService;

/**
 * Class LookupRepository
 * Namespace MatutinoFilms\SystemBundle\Repository
 */
class LookupRepository extends EntityRepository
{
    public function getLabels(array $keys = [], $order = 'label', $orderDir = 'ASC')
    {
        // Create query builder
        $queryBuilder = $this->createQueryBuilder('l');

        $queryBuilder->select(['l.label']);

        // Start Criteria
        $criteria = Criteria::create();
        $criteria->where(Criteria::expr()->in('l.slug' , $keys));

        // Add criteria to Query Builder
        $queryBuilder->addCriteria($criteria);


        // Add position condition
        $queryBuilder->orderBy('l.' . $order, $orderDir);

        // Create Query
        $query = $queryBuilder->getQuery();

        // Get object list
        $data = $query->getResult(Query::HYDRATE_ARRAY);

        if (count($data) == 0) {
            return null;
        }

        $array = [];
        foreach($data as $item) {
            $array[] = $item['label'];
        }

        // Return data
        return $array;
    }
}
