<?php

namespace MatutinoFilms\ProjectBundle\Controller;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\Query\QueryException;
use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\UserBundle\Model\UserTypeModel;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class ProjectController extends Controller
{

    /**
     * @Route(
     *     "/projects/past",
     *     name="project_past",
     *     options={
     *          "sitemap" = true,
     *          "section" = "site"
     *     }
     * )
     * @Template(
     *     template="views/project/past.html.twig"
     * )
     */
    public function pastAction()
    {
        return $this->redirectToRoute('site_index', [], 307 );

        $securityContext = $this->container->get('security.authorization_checker');

        if (false === $securityContext->isGranted('IS_AUTHENTICATED_REMEMBERED') || false === $securityContext->isGranted(['ROLE_PAST_PROJECTS'])) {
            return $this->redirectToRoute('site_index');
        }

        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        $projects = $entityManager
            ->getRepository('ProjectBundle:Project')
            ->findBy([
                'archived' => true
            ]);


        return [
            'projects' => $projects
        ];
    }

    /**
     * @Route(
     *     "/projects",
     *     name="project_index"
     * )
     * @Template(
     *     template="views/project/index.html.twig"
     * )
     */
    public function indexAction()
    {
        //return $this->redirectToRoute('site_index', [], 307 );

        $entityManager = $this
            ->getDoctrine()
            ->getManager();
      
        $projects = $entityManager
            ->getRepository('ProjectBundle:Project')
            ->getProjects([
                'private' => false,
                'archived' => false,
                'enabled' => true,
            ]);
      
        $filterIds = [];
        foreach($projects as $project) {
            foreach($project->getDetailIds('status') as $id) {
                $filterIds[$id] = $id;
            }
        }

        array_unique($filterIds);
        ksort($filterIds);
      
//         $object = $entityManager
//             ->getRepository('ProjectBundle:Project:ProjectStatus')
//             ->findOneBy([
//                 'slug' => $slug
//             ]);

        $filters = $entityManager
            ->getRepository('ProjectBundle:ProjectStatus')
            ->findBy([
                'enabled' => true
            ]);

      




        return [
            'projects' => $projects,
            'filters' => $filters,
            'filter_ids' => $filterIds,
        ];
    }

    /**
     * @Route(
     *     "/partner/{slug}",
     *     name="project_partner"
     * )
     * @Template(
     *     template="views/project/partner.html.twig"
     * )
     * @param $slug
     * @return array
     */
    public function partnerAction($slug)
    {
        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        $partner = $entityManager
           ->getRepository('ProjectBundle:ProjectPartner')
           ->findOneBy([
              'slug' => $slug
        ]);

        $projects = $partner->getProjects();

        $projectArray = new ArrayCollection();


        $filterIds = [];

      
        /*if (true === is_null($projects)) {
          return $this->redirectToRoute('site_index');
        }*/
      
        foreach($projects as $project) {
            foreach($project->getDetailIds('status') as $id) {
                $filterIds[$id] = $id;
            }
            if (true === $project->getEnabled())
            {

                $projectArray->add($project);
            }
        }

        array_unique($filterIds);
        ksort($filterIds);
      
//         $object = $entityManager
//             ->getRepository('ProjectBundle:Project:ProjectStatus')
//             ->findOneBy([
//                 'slug' => $slug
//             ]);

        $filters = $entityManager
            ->getRepository('ProjectBundle:ProjectStatus')
            ->findBy([
                'enabled' => true
            ]);

      




        return [
            'projects' => $projectArray,
            'partner' => $partner,
            'filters' => $filters,
            'filter_ids' => $filterIds,
        ];
    }

    /**
     * @Route(
     *     "/projects/filter/{type}/{slug}",
     *     name="project_filter",
     *     defaults={
     *          "type": null,
     *          "slug": null
     *      }
     * )
     * @Template(
     *     template="views/project/filter.html.twig"
     * )
     */
    public function filterAction($type, $slug)
    {
        return $this->redirectToRoute('site_index', [], 307 );

        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        $projects = $entityManager
            ->getRepository('ProjectBundle:Project')
            ->findBy([
                'enabled' => true,
                'private' => false,
                'archived' => false
            ]);

        if (true === is_null($type)) {
            $type = 'status';
        }

        $filterIds = [];
        foreach($projects as $project) {
            foreach($project->getDetailIds($type) as $id) {
                $filterIds[$id] = $id;
            }
        }

        array_unique($filterIds);
        ksort($filterIds);

        $showTba = false;
        if (true === in_array(0, $filterIds)) {
            $showTba = true;
        }

        $entity = 'ProjectBundle:Project' . ucfirst($type);

        $object = $entityManager
            ->getRepository($entity)
            ->findOneBy([
                'slug' => $slug
            ]);

        $filters = $entityManager
            ->getRepository($entity)
            ->findBy([
                'enabled' => true
            ]);

        //var_dump($filterIds);exit;

        return [
            'projects' => $projects,
            'type' => $type,
            'slug' => $slug,
            'object' => $object,
            'filters' => $filters,
            'filter_ids' => $filterIds,
            'show_tba' => $showTba
        ];
    }

    /**
     * @Route(
     *     "/project/{slug}",
     *     name="project_item"
     * )
     *
     * @param $slug
     *
     * @return Response
     *
     * @throws NoResultException
     * @throws NonUniqueResultException
     * @throws QueryException
     * @throws \Exception
     */
    public function itemAction($slug)
    {
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        /** @var Project $project */
        $project = $entityManager
            ->getRepository('ProjectBundle:Project')
            ->getProject([
                'slug' => $slug
            ]);

        $actors = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_ACTOR);
        $writers = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_WRITER);
        $producers = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_PRODUCER);
        $coProducers = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_CO_PRODUCER);
        $executiveProducers = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_EXECUTIVE_PRODUCER);
        $coExecutiveProducers = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_CO_EXECUTIVE_PRODUCER);
        $directors = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_DIRECTOR);
        $collaborators = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_COLLABORATOR);
        //$documents = $entityManager->getRepository('DocumentBundle:Document')->getProjectDocuments($project);
        $documents = $project->getDocuments();

        $soundMix = $entityManager->getRepository('SystemBundle:Lookup')->getLabels($project->getSoundMix());
        $color = $entityManager->getRepository('SystemBundle:Lookup')->getLabels($project->getColor());
        $aspectRatio = $entityManager->getRepository('SystemBundle:Lookup')->getLabels($project->getAspectRatio());
        $camera = $entityManager->getRepository('SystemBundle:Lookup')->getLabels($project->getCamera());
        $printedFilmFormat = $entityManager->getRepository('SystemBundle:Lookup')->getLabels($project->getPrintedFilmFormat());

        if (null === $project) {
            throw new NotFoundHttpException('Cannot find project');
        }

        $baseTemplate = 'views/project/item.html.twig';
        $style = null;

        if (true === $project->getMicrositeEnabled()) {

            $baseTemplate = 'views/project/microsite.html.twig';
        }

        return $this->render($baseTemplate, [
            'project' => $project,
            'actors' => $actors,
            'writers' => $writers,
            'producers' => $producers,
            'coProducers' => $coProducers,
            'executiveProducers' => $executiveProducers,
            'coExecutiveProducers' => $coExecutiveProducers,
            'directors' => $directors,
            'collaborators' => $collaborators,
            'soundMix' => $soundMix,
            'color' => $color,
            'aspectRatio' => $aspectRatio,
            'camera' => $camera,
            'printedFilmFormat' => $printedFilmFormat,
            'documents' => $documents
        ]);
    }

}
