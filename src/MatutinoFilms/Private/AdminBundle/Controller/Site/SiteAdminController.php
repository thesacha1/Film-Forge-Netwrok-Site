<?php

namespace MatutinoFilms\AdminBundle\Controller\Site;

use MatutinoFilms\AdminBundle\Controller\BaseCRUDController;
use MatutinoFilms\SiteBundle\Entity\Site;
use Sonata\AdminBundle\Controller\CRUDController;
use Sonata\AdminBundle\Exception\LockException;
use Sonata\AdminBundle\Exception\ModelManagerException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Form\Form;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Yaml\Dumper;

class SiteAdminController extends BaseCRUDController
{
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
                $submittedObject = $form->getData();
                $this->admin->setSubject($submittedObject);

                try {

                    /** @var $existingObject Site */
                    $existingObject = $this->admin->update($submittedObject);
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
