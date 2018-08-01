<?php
/*
 * This file is part of the EightCap Web Services Package.
 * (c) EightCap Pty Ltd. <customerservice@eightcap.com>
 *
 * Created (2017) by EightCap Pty Ltd.
 * @author Jon Upton <jon.upton@eightcap.com>
 */
namespace MatutinoFilms\UserBundle\Repository;

use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query;
use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\UserBundle\Entity\User;
use MatutinoFilms\UserBundle\Model\UserOrderModel;
use MatutinoFilms\UserBundle\Model\UserTypeModel;

/**
 * Class VideoRepository
 * Namespace MatutinoFilms\UserBundle\Repository
 */
class VideoRepository extends EntityRepository
{
    public function getEnabledVideos(User $user)
    {
        $queryBuilder = $this
            ->createQueryBuilder('v');

        $queryBuilder
            ->where('v.user = :user')
            ->andWhere('v.enabled = true');

        $queryBuilder->setParameter('user', $user);

        $query = $queryBuilder->getQuery();
        return $query->getResult(Query::HYDRATE_OBJECT);
    }

}
