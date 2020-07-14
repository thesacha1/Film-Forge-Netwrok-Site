<?php

namespace MatutinoFilms\AdminBundle\Controller\User;

use MatutinoFilms\AdminBundle\Utils\StringUtils;
use MatutinoFilms\AdminBundle\Controller\BaseCRUDController;
use MatutinoFilms\SystemBundle\Api\IMDB;
use MatutinoFilms\UserBundle\Entity\Video;
use MatutinoFilms\SystemBundle\MetaData\VideoMimeTypeMetaData;
use MatutinoFilms\SystemBundle\MetaData\VideoSourceMetaData;
use Sonata\AdminBundle\Exception\LockException;
use Sonata\AdminBundle\Exception\ModelManagerException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Form\Form;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class VideoAdminController extends BaseCRUDController
{
    public function getTrailer(Video $video)
    {
        switch ($video->getSource()) {
            case VideoSourceMetaData::VIDEO_TYPE_VIMEO:

                $video->setPlugin(VideoSourceMetaData::VIDEO_TYPE_VIMEO);
                $video->setCode($video->getSourceId());

                break;

            case VideoSourceMetaData::VIDEO_TYPE_IMDB:
                //tt1742334

                $imdb = new IMDB($auth = [
                    'key' => '1063a423'
                ], $options = [
                    'type' => IMDB::TYPE_MOVIE,
                ], $params = [
                    'movie_id' => $video->getSourceId()
                ]);


                $data = $imdb->execute();
                if (null !== $data && false == is_null($data) && false !== $data)
                {
                    $plugin = null;
                    $code = null;
var_dump($data);exit;
                    switch($data->trailer[0]->mimeType) {
                        case VideoMimeTypeMetaData::MP4:
                            $plugin = 'mp4';
                            $code = $data->trailer[0]->videoUrl;
                            break;
                    }
                    $video->setPlugin($plugin);
                    $video->setCode($code);
                }

                break;


            case VideoSourceMetaData::VIDEO_TYPE_TMDB:

                $client = $this->container->get('tmdb.client');

                /** @var Video $video */
                $trailers = $client->getMoviesApi()->getVideos($video->getSourceId());
                if ($trailers['results'] > 0) {
                    foreach ($trailers['results'] as $result) {
                        if ($result['type'] == 'Trailer') {
                            $video->setPlugin(strtolower($result['site']));
                            $video->setCode($result['key']);
                            break;
                        }
                    }
                }

                if ($video->getImage() == null || $video->getImage() == 'tba.jpg') {
                    $images = $client->getMoviesApi()->getImages($video->getSourceId());

                    if (count($images['backdrops'])> 0) {
                        $banner = 'https://image.tmdb.org/t/p/original/' . $images['backdrops'][0]['file_path'];

                        $imageData = file_get_contents($banner);
                        $extension = pathinfo(parse_url($banner)['path'], PATHINFO_EXTENSION);

                        $file = StringUtils::slugify($video->getLabel());

                        $fileName = $this->getParameter('kernel.root_dir') . '/../web/img/videos/' . $file . '.' . $extension;

                        $fs = new Filesystem();
                        $fs->dumpFile($fileName, $imageData);

                        $video->setImage($file . '.' . $extension);
                    }

                }

                break;

            case VideoSourceMetaData::VIDEO_TYPE_YOUTUBE:
                $video->setPlugin(VideoSourceMetaData::VIDEO_TYPE_YOUTUBE);
                $video->setCode($video->getSourceId());
                break;
        }

    }


    /**
     * Edit action.
     *
     * @param int|string|null $id
     *
     * @return Response|RedirectResponse
     *
     * @throws NotFoundHttpException If the object does not exist
     * @throws AccessDeniedException If access is not granted
     * @throws \Exception
     */
    public function editAction($id = null)
    {
        $request = $this->getRequest();
        // the key used to lookup the template
        $templateKey = 'edit';

        $id = $request->get($this->admin->getIdParameter());
        $existingObject = $this->admin->getObject($id);

        if (!$existingObject) {
            throw $this->createNotFoundException(sprintf('unable to find the object with id: %s', $id));
        }

        $this->admin->checkAccess('edit', $existingObject);

        $preResponse = $this->preEdit($request, $existingObject);
        if (null !== $preResponse) {
            return $preResponse;
        }

        $this->admin->setSubject($existingObject);
        $objectId = $this->admin->getNormalizedIdentifier($existingObject);

        /** @var $form Form */
        $form = $this->admin->getForm();
        $form->setData($existingObject);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            //TODO: remove this check for 4.0
            if (method_exists($this->admin, 'preValidate')) {
                $this->admin->preValidate($existingObject);
            }
            $isFormValid = $form->isValid();

            // persist if the form was valid and if in preview mode the preview was approved
            if ($isFormValid && (!$this->isInPreviewMode() || $this->isPreviewApproved())) {
                $submittedObject = $form->getData();
                $this->admin->setSubject($submittedObject);

                try {

                    $this->getTrailer($submittedObject);

                    $existingObject = $this->admin->update($submittedObject);

                    if ($this->isXmlHttpRequest()) {
                        return $this->renderJson([
                            'result' => 'ok',
                            'objectId' => $objectId,
                            'objectName' => $this->escapeHtml($this->admin->toString($existingObject)),
                        ], 200, []);
                    }

                    $this->addFlash(
                        'sonata_flash_success',
                        $this->trans(
                            'flash_edit_success',
                            ['%name%' => $this->escapeHtml($this->admin->toString($existingObject))],
                            'SonataAdminBundle'
                        )
                    );

                    // redirect to edit mode
                    return $this->redirectTo($existingObject);
                } catch (ModelManagerException $e) {
                    $this->handleModelManagerException($e);

                    $isFormValid = false;
                } catch (LockException $e) {
                    $this->addFlash('sonata_flash_error', $this->trans('flash_lock_error', [
                        '%name%' => $this->escapeHtml($this->admin->toString($existingObject)),
                        '%link_start%' => '<a href="'.$this->admin->generateObjectUrl('edit', $existingObject).'">',
                        '%link_end%' => '</a>',
                    ], 'SonataAdminBundle'));
                }
            }

            // show an error message if the form failed validation
            if (!$isFormValid) {
                if (!$this->isXmlHttpRequest()) {
                    $this->addFlash(
                        'sonata_flash_error',
                        $this->trans(
                            'flash_edit_error',
                            ['%name%' => $this->escapeHtml($this->admin->toString($existingObject))],
                            'SonataAdminBundle'
                        )
                    );
                }
            } elseif ($this->isPreviewRequested()) {
                // enable the preview template if the form was valid and preview was requested
                $templateKey = 'preview';
                $this->admin->getShow();
            }
        }

        $formView = $form->createView();
        // set the theme for the current Admin Form
        $this->setFormTheme($formView, $this->admin->getFormTheme());

        return $this->render($this->admin->getTemplate($templateKey), [
            'action' => 'edit',
            'form' => $formView,
            'object' => $existingObject,
            'objectId' => $objectId,
        ], null);
    }

    /**
     * Create action.
     *
     * @return Response
     *
     * @throws AccessDeniedException If access is not granted
     * @throws \ReflectionException
     */
    public function createAction()
    {
        $request = $this->getRequest();
        // the key used to lookup the template
        $templateKey = 'edit';

        $this->admin->checkAccess('create');

        $class = new \ReflectionClass($this->admin->hasActiveSubClass() ? $this->admin->getActiveSubClass() : $this->admin->getClass());

        if ($class->isAbstract()) {
            return $this->render(
                'SonataAdminBundle:CRUD:select_subclass.html.twig',
                array(
                    'base_template' => $this->getBaseTemplate(),
                    'admin' => $this->admin,
                    'action' => 'create',
                ),
                null
            );
        }

        $newObject = $this->admin->getNewInstance();

        $preResponse = $this->preCreate($request, $newObject);
        if ($preResponse !== null) {
            return $preResponse;
        }

        $this->admin->setSubject($newObject);

        /** @var $form \Symfony\Component\Form\Form */
        $form = $this->admin->getForm();
        $form->setData($newObject);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            //TODO: remove this check for 4.0
            if (method_exists($this->admin, 'preValidate')) {
                $this->admin->preValidate($newObject);
            }
            $isFormValid = $form->isValid();

            // persist if the form was valid and if in preview mode the preview was approved
            if ($isFormValid && (!$this->isInPreviewMode() || $this->isPreviewApproved())) {
                $submittedObject = $form->getData();
                $this->admin->setSubject($submittedObject);
                $this->admin->checkAccess('create', $submittedObject);

                try {
                    $this->getTrailer($submittedObject);
                    $newObject = $this->admin->create($submittedObject);

                    if ($this->isXmlHttpRequest()) {
                        return $this->renderJson(array(
                            'result' => 'ok',
                            'objectId' => $this->admin->getNormalizedIdentifier($newObject),
                        ), 200, array());
                    }

                    $this->addFlash(
                        'sonata_flash_success',
                        $this->trans(
                            'flash_create_success',
                            array('%name%' => $this->escapeHtml($this->admin->toString($newObject))),
                            'SonataAdminBundle'
                        )
                    );

                    // redirect to edit mode
                    return $this->redirectTo($newObject);
                } catch (ModelManagerException $e) {
                    $this->handleModelManagerException($e);

                    $isFormValid = false;
                }
            }

            // show an error message if the form failed validation
            if (!$isFormValid) {
                if (!$this->isXmlHttpRequest()) {
                    $this->addFlash(
                        'sonata_flash_error',
                        $this->trans(
                            'flash_create_error',
                            array('%name%' => $this->escapeHtml($this->admin->toString($newObject))),
                            'SonataAdminBundle'
                        )
                    );
                }
            } elseif ($this->isPreviewRequested()) {
                // pick the preview template if the form was valid and preview was requested
                $templateKey = 'preview';
                $this->admin->getShow();
            }
        }


        $formView = $form->createView();
        // set the theme for the current Admin Form
        $this->setFormTheme($formView, $this->admin->getFormTheme());

        return $this->render($this->admin->getTemplate($templateKey), array(
            'action' => 'create',
            'form' => $formView,
            'object' => $newObject,
            'objectId' => null,
        ), null);
    }

}
