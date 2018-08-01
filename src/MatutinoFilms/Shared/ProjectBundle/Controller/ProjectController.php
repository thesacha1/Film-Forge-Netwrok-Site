<?php

namespace MatutinoFilms\ProjectBundle\Controller;

use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\UserBundle\Model\UserTypeModel;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\RedirectResponse;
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

        return [
            'projects' => $projects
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
     */
    public function itemAction($slug)
    {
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
        $directors = $entityManager->getRepository('UserBundle:User')->getCastingCrew($project, UserTypeModel::TYPE_DIRECTOR);

        if (null === $project) {
            throw new NotFoundHttpException('Cannot find project');
        }

        $baseTemplate = 'views/project/item.html.twig';
        $style = null;

        if (true === $project->getMicrositeEnabled()) {

            $baseTemplate = 'views/project/microsite.html.twig';
        }

        //dump($project);exit;

        return $this->render($baseTemplate, [
            'project' => $project,
            'actors' => $actors,
            'writers' => $writers,
            'producers' => $producers,
            'directors' => $directors
        ]);
    }

}
