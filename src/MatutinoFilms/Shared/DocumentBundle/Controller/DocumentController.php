<?php

namespace MatutinoFilms\DocumentBundle\Controller;

use MatutinoFilms\DocumentBundle\Entity\Document;
use MatutinoFilms\UserBundle\Entity\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DocumentController extends Controller
{
    /**
     * @Route(
     *     "/documents/{project}",
     *     name="document_index"
     * )
     * @Template(
     *     template="views/document/index.html.twig"
     * )
     */
    public function indexAction($project = null)
    {
        $entityManager = $this->getDoctrine()->getManager();

        $site = $this->get('mf.site.service.site');
        $documentEnabled = $site->getSite()->getDocumentEnabled();

        if (false === $documentEnabled) {
            return $this->redirectToRoute('site_index');
        }

        $securityContext = $this->container->get('security.authorization_checker');

        if ($securityContext->isGranted('IS_AUTHENTICATED_REMEMBERED') && $securityContext->isGranted('ROLE_DOCUMENT_LIST')) {

            /** @var User $user */
            $user = $this->getUser();
            $documents = $user->getDocuments();

            $projects = $entityManager->getRepository('ProjectBundle:Project')->getProjects();

            if (false === is_null($project)) {

                $documents = $documents->filter(
                    function($entry) use ($project) {
                        return $entry->getProject()->getSlug() == $project;
                    }
                );
            }

            return [
                'project' => $project,
                'projects' => $projects,
                'user' => $user,
                'documents' => $documents
            ];
        } else {
            throw new NotFoundHttpException('Page not found');
        }

    }

    /**
     * @Route(
     *     "/document/download/{slug}",
     *     name="document_download"
     * )
     */
    public function downloadAction($slug)
    {
        $securityContext = $this->container->get('security.authorization_checker');

        if ($securityContext->isGranted('IS_AUTHENTICATED_REMEMBERED') && $securityContext->isGranted('ROLE_DOCUMENT_DOWNLOAD')) {

            $entityManager = $this
                ->getDoctrine()
                ->getManager();

            $document = $entityManager
                ->getRepository('DocumentBundle:Document')
                ->findOneBy([
                    'slug' => $slug
                ]);

            $downloadHandler = $this
                ->get('vich_uploader.download_handler');

            return $downloadHandler->downloadObject($document, 'fileObject', Document::class, $document->getFile());
        } else {
            throw new NotFoundHttpException('Invalid permission');
        }
    }



}
