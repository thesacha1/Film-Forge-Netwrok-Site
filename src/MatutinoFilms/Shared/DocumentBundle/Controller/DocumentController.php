<?php

namespace MatutinoFilms\DocumentBundle\Controller;

use MatutinoFilms\DocumentBundle\Entity\Document;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DocumentController extends Controller
{
    /**
     * @Route(
     *     "/documents",
     *     name="document_index"
     * )
     * @Template(
     *     template="views/document/index.html.twig"
     * )
     */
    public function indexAction()
    {
        $entityManager = $this->getDoctrine()->getManager();

        $session = $this->get('session');
        $site = $session->get('_site');
        $documentEnabled = $site['documentEnabled'];

        if (false === $documentEnabled) {
            return $this->redirectToRoute('site_index');
        }

        $securityContext = $this->container->get('security.authorization_checker');

        if ($securityContext->isGranted('IS_AUTHENTICATED_REMEMBERED') && $securityContext->isGranted('ROLE_DOCUMENT_LIST')) {

            $user = $this->getUser();

            //var_dump($user->getDocuments());exit;

            return [
                'user' => $user,
                'documents' => $user->getDocuments()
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
     *
     * @param $slug
     *
     * @return StreamedResponse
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

    /**
     * @Route(
     *     "/document/protected/download/{slug}",
     *     name="document_protected_download"
     * )
     *
     * @param Request $request
     * @param $slug
     *
     * @return Response|StreamedResponse
     */
    public function protectedDownloadAction(Request $request, $slug)
    {
        $entityManager = $this
            ->getDoctrine()
            ->getManager();

        $document = $entityManager
            ->getRepository('DocumentBundle:Document')
            ->findOneBy([
                'slug' => $slug
            ]);

        if ($request->isMethod('POST')) {

            $password = $request->request->get('password');

            $site = $this->get('ff.service.site');

            if (true === $site->checkPassword($password)) {

                $downloadHandler = $this
                    ->get('vich_uploader.download_handler');

                return $downloadHandler->downloadObject(
                    $document,
                    'fileObject',
                    Document::class,
                    $document->getFile()
                );

            } else {
                $this->get('session')->getFlashBag()->add('error', 'Invalid Password');
            }

        }

        return $this->render('views/document/password.html.twig', [
            'document' => $document
        ]);
    }
}
