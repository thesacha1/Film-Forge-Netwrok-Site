<?php
namespace MatutinoFilms\AdminBundle\Controller\Site;

use MatutinoFilms\AdminBundle\Controller\BaseCRUDController;
use MatutinoFilms\SiteBundle\Entity\Site;
use Sonata\AdminBundle\Exception\LockException;
use Sonata\AdminBundle\Exception\ModelManagerException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Form\Form;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use ZipArchive;

/**
 * Class SiteAdminController
 * @package MatutinoFilms\AdminBundle\Controller\Site
 */
class SiteAdminController extends BaseCRUDController
{
    /**
     * @return RedirectResponse
     */
    public function refreshAction()
    {
        $fs = new Filesystem();
        $fs->remove($this->container->getParameter('kernel.cache_dir') . '/../../sessions/*');

        $this->container->get('session')->remove('_site');

        $this->addFlash(
            'sonata_flash_success',
            'Site refreshed. User sessions reset'
        );

        return $this->redirectToRoute('site_list');
    }

    /**
     * @return RedirectResponse|Response|null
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
            return $this->renderWithExtraParams(
                '@SonataAdmin/CRUD/select_subclass.html.twig',
                [
                    'base_template' => $this->getBaseTemplate(),
                    'admin' => $this->admin,
                    'action' => 'create',
                ],
                null
            );
        }

        $newObject = $this->admin->getNewInstance();

        $preResponse = $this->preCreate($request, $newObject);
        if (null !== $preResponse) {
            return $preResponse;
        }

        $this->admin->setSubject($newObject);

        /** @var $form \Symfony\Component\Form\Form */
        $form = $this->admin->getForm();
        $form->setData($newObject);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $isFormValid = $form->isValid();

            // persist if the form was valid and if in preview mode the preview was approved
            if ($isFormValid && (!$this->isInPreviewMode() || $this->isPreviewApproved())) {
                $submittedObject = $form->getData();
                $this->admin->setSubject($submittedObject);
                $this->admin->checkAccess('create', $submittedObject);

                try {

                    $salt = strtoupper(bin2hex(openssl_random_pseudo_bytes(16)));
                    $submittedObject->setSalt($salt);
                    $newObject = $this->admin->create($submittedObject);

                    /** @var File $favicon */
                    $favicon = $form->get('favicon')->getData();
                    if (false === is_null($favicon)) {
                        $zip = new ZipArchive();
                        $x = $zip->open($favicon->getRealPath());

                        if ($x === true) {
                            $zip->extractTo($this->container->getParameter('kernel.root_dir') . '/../web/img/site/' . $submittedObject->getSlug() . '/');
                            $zip->close();

                            #unlink($file_to_open);
                        } else {
                            die("There was a problem with the favicon. Please try again!");
                        }
                    }


                    if ($this->isXmlHttpRequest()) {
                        return $this->renderJson([
                            'result' => 'ok',
                            'objectId' => $this->admin->getNormalizedIdentifier($newObject),
                        ], 200, []);
                    }

                    $this->addFlash(
                        'sonata_flash_success',
                        $this->trans(
                            'flash_create_success',
                            ['%name%' => $this->escapeHtml($this->admin->toString($newObject))],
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
                            ['%name%' => $this->escapeHtml($this->admin->toString($newObject))],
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

        // NEXT_MAJOR: Remove this line and use commented line below it instead
        $template = $this->admin->getTemplate($templateKey);
        // $template = $this->templateRegistry->getTemplate($templateKey);

        return $this->renderWithExtraParams($template, [
            'action' => 'create',
            'form' => $formView,
            'object' => $newObject,
            'objectId' => null,
        ], null);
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
     *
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
        if ($preResponse !== null) {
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
                /** @var Site $submittedObject */
                $submittedObject = $form->getData();
                $this->admin->setSubject($submittedObject);

                try {

                    if (false === empty($submittedObject->getPassword())) {
                        $salted = $submittedObject->getPassword() . '{' . $existingObject->getSalt() . '}';
                        $encoded = sha1($salted);

                        $submittedObject->setPassword($encoded);
                    }

                    /** @var $existingObject Site */
                    $existingObject = $this->admin->update($submittedObject);

                    /** @var File $favicon */
                    $favicon = $form->get('favicon')->getData();
                    if (false === is_null($favicon)) {
                        $zip = new ZipArchive();
                        $x = $zip->open($favicon->getRealPath());

                        $faviconPath = $this->container->getParameter('kernel.root_dir') . '/../web/img/site/' . $submittedObject->getSlug() . '/';

                        if ($x === true) {
                            $zip->extractTo($faviconPath);
                            $zip->close();
                        } else {
                            die("There was a problem with the favicon. Please try again!");
                        }
                    }

                    /** @var UploadedFile $headerImage1 */
                    $headerImage1 = $form->get('headerImage1')->getData();
                    /** @var UploadedFile $headerImage2 */
                    $headerImage2 = $form->get('headerImage2')->getData();
                    /** @var UploadedFile $headerImage3 */
                    $headerImage3 = $form->get('headerImage3')->getData();
                    /** @var UploadedFile $headerImage4 */
                    $headerImage4 = $form->get('headerImage4')->getData();
                    /** @var UploadedFile $headerImage5 */
                    $headerImage5 = $form->get('headerImage5')->getData();

                    $headerImage1Enabled = !is_null($headerImage1);
                    $headerImage2Enabled = !is_null($headerImage2);
                    $headerImage3Enabled = !is_null($headerImage3);
                    $headerImage4Enabled = !is_null($headerImage4);
                    $headerImage5Enabled = !is_null($headerImage5);

                    if (true === $headerImage1Enabled ||
                        true === $headerImage2Enabled ||
                        true === $headerImage3Enabled ||
                        true === $headerImage4Enabled ||
                        true === $headerImage5Enabled) {
                        $headerImages = [];

                        $headerImagePath = $this->container->getParameter('kernel.root_dir') . '/Resources/site/' . $submittedObject->getSlug() . '/header/';

                        if (true === $headerImage1Enabled) {
                            $headerImage1Name = 'header-1.' . $headerImage1->getClientOriginalExtension();
                            $headerImage1Order = $form->get('headerImage1Order')->getData();
                            $headerImage1->move($headerImagePath, $headerImage1Name);
                            $headerImages[] = [
                                'position' => $headerImage1Order,
                                'image' => $headerImage1Name
                            ];
                        }


                        if (true === $headerImage2Enabled) {
                            $headerImage2Name = 'header-2.' . $headerImage2->getClientOriginalExtension();
                            $headerImage2Order = $form->get('headerImage2Order')->getData();
                            $headerImage2->move($headerImagePath, $headerImage2Name);
                            $headerImages[] = [
                                'position' => $headerImage2Order,
                                'image' => $headerImage2Name
                            ];
                        }


                        if (true === $headerImage3Enabled) {
                            $headerImage3Name = 'header-3.' . $headerImage3->getClientOriginalExtension();
                            $headerImage3Order = $form->get('headerImage3Order')->getData();
                            $headerImage3->move($headerImagePath, $headerImage3Name);
                            $headerImages[] = [
                                'position' => $headerImage3Order,
                                'image' => $headerImage3Name
                            ];
                        }

                        if (true === $headerImage4Enabled) {
                            $headerImage4Name = 'header-4.' . $headerImage4->getClientOriginalExtension();
                            $headerImage4Order = $form->get('headerImage4Order')->getData();
                            $headerImage4->move($headerImagePath, $headerImage4Name);
                            $headerImages[] = [
                                'position' => $headerImage4Order,
                                'image' => $headerImage4Name
                            ];
                        }


                        if (true === $headerImage5Enabled) {
                            $headerImage5Name = 'header-5.' . $headerImage5->getClientOriginalExtension();
                            $headerImage5Order = $form->get('headerImage5Order')->getData();
                            $headerImage5->move($headerImagePath, $headerImage5Name);
                            $headerImages[] = [
                                'position' => $headerImage5Order,
                                'image' => $headerImage5Name
                            ];
                        }

                        unset($headerImage1, $headerImage2, $headerImage3, $headerImage4, $headerImage5);
                        $submittedObject->setHeaderImages($headerImages);

                    }



                    #var_dump($headerImages);exit;


                    $existingObject = $this->admin->update($submittedObject);

                    #var_dump($files);exit;

                    /*var_dump($form->get('favicon')->getData());
                    exit;*/
                    /*
                    $yml = ['site'];
                    $yml['site']['maintenance'] = $existingObject->getMaintenanceMode();
                    $yml['site']['title'] = $existingObject->getTitle();
                    $yml['site']['welcome'] = $existingObject->getWelcome();
                    $yml['site']['about'] = $existingObject->getAbout();
                    $yml['site']['contact'] = [];
                    $yml['site']['contact']['address'] = $existingObject->getAddress();
                    $yml['site']['contact']['telephone'] = ($existingObject->getTelephoneEnabled() ? $existingObject->getTelephone() : false);
                    $yml['site']['contact']['mobile'] = ($existingObject->getMobileEnabled() ? $existingObject->getMobile() : false);
                    $yml['site']['contact']['email'] = ($existingObject->getEmailEnabled() ? $existingObject->getEmail() : false);
                    $yml['site']['contact']['appear_in'] = ($existingObject->getAppearInEnabled() ? $existingObject->getAppearIn() : false);
                    $yml['site']['social'] = [];
                    $yml['site']['social']['imdb'] = ($existingObject->getImdbEnabled() ? $existingObject->getImdb() : false);
                    $yml['site']['social']['twitter'] = ($existingObject->getTwitterEnabled() ? $existingObject->getTwitter() : false);
                    $yml['site']['social']['facebook'] = ($existingObject->getFacebookEnabled() ? $existingObject->getFacebook() : false);

                    $dumper = new Dumper();

                    $yaml = $dumper->dump($yml);
                    $path = $this->container->get('kernel')->getRootDir() . '/config/parameters.site.yml';
                    file_put_contents($path, $yaml);*/

                    if ($this->isXmlHttpRequest()) {
                        return $this->renderJson(array(
                            'result' => 'ok',
                            'objectId' => $objectId,
                            'objectName' => $this->escapeHtml($this->admin->toString($existingObject)),
                        ), 200, array());
                    }

                    $this->addFlash(
                        'sonata_flash_success',
                        $this->trans(
                            'flash_edit_success',
                            array('%name%' => $this->escapeHtml($this->admin->toString($existingObject))),
                            'SonataAdminBundle'
                        )
                    );

                    // redirect to edit mode
                    return $this->redirectTo($existingObject);
                } catch (ModelManagerException $e) {
                    $this->handleModelManagerException($e);

                    $isFormValid = false;
                } catch (LockException $e) {
                    $this->addFlash('sonata_flash_error', $this->trans('flash_lock_error', array(
                        '%name%' => $this->escapeHtml($this->admin->toString($existingObject)),
                        '%link_start%' => '<a href="'.$this->admin->generateObjectUrl('edit', $existingObject).'">',
                        '%link_end%' => '</a>',
                    ), 'SonataAdminBundle'));
                }
            }

            // show an error message if the form failed validation
            if (!$isFormValid) {
                if (!$this->isXmlHttpRequest()) {
                    $this->addFlash(
                        'sonata_flash_error',
                        $this->trans(
                            'flash_edit_error',
                            array('%name%' => $this->escapeHtml($this->admin->toString($existingObject))),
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

        return $this->render($this->admin->getTemplate($templateKey), array(
            'action' => 'edit',
            'form' => $formView,
            'object' => $existingObject,
            'objectId' => $objectId,
        ), null);
    }

}
