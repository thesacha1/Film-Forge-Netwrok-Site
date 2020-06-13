<?php

namespace MatutinoFilms\AdminBundle\Controller\User;

use MatutinoFilms\AdminBundle\Controller\BaseCRUDController;
use MatutinoFilms\SystemBundle\Api\IMDB;
use MatutinoFilms\UserBundle\Entity\User;
use MatutinoFilms\UserBundle\Entity\Video;
use MatutinoFilms\SystemBundle\MetaData\VideoTypeMetaData;
use Sonata\AdminBundle\Exception\LockException;
use Sonata\AdminBundle\Exception\ModelManagerException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Form\Form;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\Exception\AccessDeniedException;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Class UserAdminController
 * @package MatutinoFilms\AdminBundle\Controller\User
 */
class UserAdminController extends BaseCRUDController
{

    private function getImdbImage(User $object)
    {
        /*$imdb = IMDB::instance();
        $imdb->setApiKey('1063a423');*/

        /** @var Video $video */
        foreach($object->getVideos() as $video) {

            if ($video->getType() == VideoTypeMetaData::VIDEO_TYPE_IMAGE) {

                if ($video->getImage() === null && $video->getImageObject() === null) {

                    if ($video->getImdb()) {

                        $data = $imdb->call(IMDB::TYPE_MOVIE, [
                            'movie_id' => $video->getImdb()
                        ]);

                        if ($imdb->isSuccess()) {

                            $data = $imdb->getData();

                            if ($data->poster->thumb) {
                                $image = $data->poster->thumb;

                                /*$imageInfo = parse_url($image);
                                $parts = explode('/', $imageInfo['path']);

                                end($parts);         // move the internal pointer to the end of the array
                                $key = key($parts);

                                $
                                dump($key);
                                exit;*/

                                $imageData = file_get_contents($image);
                                $extension = pathinfo(parse_url($image)['path'], PATHINFO_EXTENSION);
                                $fileName = $this->getParameter('kernel.root_dir') . '/../web/img/videos/' . $video->getSlug() . '.' . $extension;

                                $fs = new Filesystem();
                                $fs->dumpFile($fileName, $imageData);

                                $video->setImage($video->getSlug() . '.' . $extension);
                            }
                        }
                    }
                }
            }

            if ($video->getType() === VideoTypeMetaData::VIDEO_TYPE_IMDB) {

                $url = 'http://www.imdb.com/title/' . $video->getImdb() . '/videoplayer/' . $video->getCode();

                $curl = curl_init();


                $user_agent = [
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.36',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_1) AppleWebKit/601.2.7 (KHTML, like Gecko) Version/9.0.1 Safari/601.2.7',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11) AppleWebKit/601.1.56 (KHTML, like Gecko) Version/9.0 Safari/601.1.56',
                    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_10_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/46.0.2490.80 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 6.1; WOW64; rv:41.0) Gecko/20100101 Firefox/41.0',
                    'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/45.0.2454.101 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/46.0.2490.80 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/46.0.2490.71 Safari/537.36',
                    'Mozilla/5.0 (Windows NT 6.1; WOW64; Trident/7.0; rv:11.0) like Gecko',
                    'Mozilla/5.0 (Windows NT 6.1; WOW64; Trident/7.0; AS; rv:11.0) like Gecko',
                    'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13',
                    'Mozilla/5.0 (compatible, MSIE 11, Windows NT 6.3; Trident/7.0; rv:11.0) like Gecko',
                    'Mozilla/5.0 (compatible; MSIE 10.0; Windows NT 6.1; Trident/5.0)',
                    'Mozilla/5.0 (Windows; U; Windows NT 5.1; de; rv:1.9.2.3) Gecko/20100401 Firefox/3.6.3'
                ];
                // http://php.net/manual/en/function.curl-setopt.php
                $options = [
                    CURLOPT_RETURNTRANSFER => true, 	// return web page
                    CURLOPT_HEADER         => true, 	//return headers in addition to content
                    CURLOPT_FOLLOWLOCATION => true, 	// follow redirects
                    #CURLOPT_ENCODING       => "", 		// handle all encodings
                    #CURLOPT_AUTOREFERER    => true, 	// set referer on redirect
                    CURLOPT_CONNECTTIMEOUT => 120, 		// timeout on connect
                    CURLOPT_TIMEOUT        => 120, 		// timeout on response
                    CURLOPT_MAXREDIRS      => 10, 		// stop after 10 redirects
                    CURLINFO_HEADER_OUT    => true,
                    CURLOPT_SSL_VERIFYPEER => false, 	// Disabled SSL Cert checks
                    CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                    //CURLOPT_COOKIE         => ( array_key_exists('cookies', $custom) ? $custom['cookies'] : null ),
                    CURLOPT_USERAGENT      => $user_agent[array_rand($user_agent)],
                ];
                dump($options);

                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt_array($curl, $options);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                $contents = curl_exec($curl);
                curl_close($curl);

                preg_match('/"videoUrl":"(.*?)"}/', $contents, $links);

                dump($url, $contents, $links);exit;

                if (null == $url) {
                    return 'Unable to load data';
                }
                $media = $this->oEmbed->embed($url);
            }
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

                /** @var User $submittedObject */
                $submittedObject = $form->getData();
                $this->admin->setSubject($submittedObject);

                try {

                    $avatarObject = $submittedObject->getAvatarObject();
                    $imageValid = true;

                    if ($avatarObject != null) {

                        $mimeTypes = [
                            'image/jpg',
                            'image/jpeg',
                            'image/png'
                        ];

                        if (false === in_array($avatarObject->getMimeType(), $mimeTypes)) {
                            $imageValid = false;
                            $form->get('avatarObject')->addError(new FormError('Invalid image type. Image must be one of the following types: jpg, png'));
                        }
                        $info = getimagesize($avatarObject);
                        list($x, $y) = $info;

                        if ($x !== $y) {
                            $imageValid = false;
                            $form->get('avatarObject')->addError(new FormError('Invalid image dimension. The image must be a square'));
                        }

                    }

                    if ($imageValid == true) {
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
                    }
                } catch (ModelManagerException $e) {
                    $this->handleModelManagerException($e);

                    $isFormValid = false;
                } catch (LockException $e) {
                    $this->addFlash('sonata_flash_error', $this->trans('flash_lock_error', [
                        '%name%' => $this->escapeHtml($this->admin->toString($existingObject)),
                        '%link_start%' => '<a href="'.$this->admin->generateObjectUrl('edit', $existingObject).'">',
                        '%link_end%' => '</a>',
                    ], 'SonataAdminBundle'));
                } catch (\Exception $e) {
                    $isFormValid = false;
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
                null,
                $request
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

                    $avatarObject = $submittedObject->getAvatarObject();
                    $imageValid = true;

                    if ($avatarObject != null) {

                        $mimeTypes = [
                            'image/jpg',
                            'image/jpeg',
                            'image/png'
                        ];

                        if (false === in_array($avatarObject->getMimeType(), $mimeTypes)) {
                            $imageValid = false;
                            $form->get('avatarObject')->addError(new FormError('Invalid image type. Image must be one of the following types: jpg, png'));
                        }
                        $info = getimagesize($avatarObject);
                        list($x, $y) = $info;

                        if ($x !== $y) {
                            $imageValid = false;
                            $form->get('avatarObject')->addError(new FormError('Invalid image dimension. The image must be a square'));
                        }

                    }

                    if ($imageValid == true) {

                        $this->getImdbImage($submittedObject);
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
                    }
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
