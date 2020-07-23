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
 * Class SiteRepository
 * Namespace MatutinoFilms\UserBundle\Repository
 */
class UserRepository extends EntityRepository
{
    /**
     * @param Project $project
     * @param $type
     * @return mixed
     * @throws \Exception
     */
    public function getCastingCrew(Project $project, $type)
    {
        $queryBuilder = $this
            ->createQueryBuilder('u');

        switch ($type) {
            case UserTypeModel::TYPE_ACTOR:
                $queryBuilder->join('u.actorProjects', 'p');
                $orderField = $project->getActorOrder();
                break;
            case UserTypeModel::TYPE_DIRECTOR:
                $queryBuilder->join('u.directorProjects', 'p');
                $orderField = $project->getDirectorOrder();
                break;
            case UserTypeModel::TYPE_PRODUCER:
                $queryBuilder->join('u.producerProjects', 'p');
                $orderField = $project->getProducerOrder();
                break;
            case UserTypeModel::TYPE_CO_PRODUCER:
                $queryBuilder->join('u.coProducerProjects', 'p');
                $orderField = $project->getCoProducerOrder();
                break;
            case UserTypeModel::TYPE_EXECUTIVE_PRODUCER:
                $queryBuilder->join('u.executiveProducerProjects', 'p');
                $orderField = $project->getExecutiveProducerOrder();
                break;
            case UserTypeModel::TYPE_CO_EXECUTIVE_PRODUCER:
                $queryBuilder->join('u.coExecutiveProducerProjects', 'p');
                $orderField = $project->getCoExecutiveProducerOrder();
                break;
            case UserTypeModel::TYPE_WRITER:
                $queryBuilder->join('u.writerProjects', 'p');
                $orderField = $project->getWriterOrder();
                break;
            case UserTypeModel::TYPE_COLLABORATOR:
                $queryBuilder->join('u.collaboratorProjects', 'p');
                $orderField = $project->getCollaboratorOrder();
                break;
            default:
                throw new \Exception('Join type not set');
                break;
        }

        $queryBuilder
            ->where('p.id = ' . $project->getId())
            ->andWhere('u.enabled = true');


        switch ($orderField) {
            case UserOrderModel::ORDER_LAST_NAME:
                $queryBuilder->orderBy('u.lastname', Criteria::ASC);
                break;
            case UserOrderModel::ORDER_FIRST_NAME:
                $queryBuilder->orderBy('u.firstname', Criteria::ASC);
                break;
            case UserOrderModel::ORDER_CREATED:
                $queryBuilder->orderBy('u.createdAt', Criteria::ASC);
                break;
        }

        $query = $queryBuilder->getQuery();

        return $query->getResult(Query::HYDRATE_OBJECT);
    }


}
