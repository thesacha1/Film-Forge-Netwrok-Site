<?php

/*
 * This file is part of the FOSUserBundle package.
 *
 * (c) FriendsOfSymfony <http://friendsofsymfony.github.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace MatutinoFilms\UserBundle\Controller;


use FOS\UserBundle\Event\FilterUserResponseEvent;
use FOS\UserBundle\Event\FormEvent;
use FOS\UserBundle\Event\GetResponseUserEvent;
use FOS\UserBundle\Form\Factory\FactoryInterface;
use FOS\UserBundle\FOSUserEvents;
use FOS\UserBundle\Model\UserInterface;
use FOS\UserBundle\Model\UserManagerInterface;
use FOS\UserBundle\Controller\ProfileController as BaseProfileController;
use MatutinoFilms\UserBundle\Form\Type\ProfileType;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use JMS\DiExtraBundle\Annotation\Inject;
use JMS\DiExtraBundle\Annotation\InjectParams;
use JMS\DiExtraBundle\Annotation\Service;

/**
 * Controller managing the user profile.
 *
 * @author Christophe Coevoet <stof@notk.org>
 */
class ProfileController extends BaseProfileController
{
    /**
     * @InjectParams({
     *     "eventDispatcher" = @Inject("event_dispatcher"),
     *     "formFactory" = @Inject("fos_user.profile.form.factory"),
     *     "userManager" = @Inject("fos_user.user_manager")
     * })
     */
    public function __construct(EventDispatcherInterface $eventDispatcher, FactoryInterface $formFactory, UserManagerInterface $userManager)
    {
        parent::__construct($eventDispatcher, $formFactory, $userManager);
    }

    /**
     * Show the user.
     */
    /**
     * @Template(
     *     template="views/profile/show.html.twig"
     * )
     */
    public function showAction()
    {
        $entityManager = $this->getDoctrine()->getManager();

        if (false === $siteInfo->getLoginEnabled()) {
            return $this->redirectToRoute('site_index');
        }

        $user = $this->getUser();
        if (!is_object($user) || !$user instanceof UserInterface) {
            throw new AccessDeniedException('This user does not have access to this section.');
        }

        return [
            'user' => $user,
        ];
    }

    /**
     * @Route(
     *     "profile/edit",
     *     name="profile_edit"
     * )
     * @Template(
     *     template="views/profile/edit.html.twig"
     * )
     */
    public function editAction(Request $request)
    {
        $siteService = $this->get('mf.site.service.site');

        $entityManager = $this->getDoctrine()->getManager();

        if (false === $siteService->getSite()->getLoginEnabled()) {
            return $this->redirectToRoute('site_index');
        }

        $user = $this->getUser();
        if (!is_object($user) || !$user instanceof UserInterface) {
            throw new AccessDeniedException('This user does not have access to this section.');
        }

        /** @var $dispatcher EventDispatcherInterface */
        $dispatcher = $this->get('event_dispatcher');

        $event = new GetResponseUserEvent($user, $request);
        $dispatcher->dispatch(FOSUserEvents::PROFILE_EDIT_INITIALIZE, $event);

        if (null !== $event->getResponse()) {
            return $event->getResponse();
        }

        /** @var $formFactory FactoryInterface */
        //$formFactory = $this->get('fos_user.profile.form.fatory');

        $form = $this->createForm(ProfileType::class, $user);

        //$form = $formFactory->createForm();
        //$form->setData($user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var $userManager UserManagerInterface */
            $userManager = $this->get('fos_user.user_manager');

            $event = new FormEvent($form, $request);
            $dispatcher->dispatch(FOSUserEvents::PROFILE_EDIT_SUCCESS, $event);

            $userManager->updateUser($user);

            if (null === $response = $event->getResponse()) {
                $url = $this->generateUrl('fos_user_profile_show');
                $response = new RedirectResponse($url);
            }

            $dispatcher->dispatch(FOSUserEvents::PROFILE_EDIT_COMPLETED, new FilterUserResponseEvent($user, $request, $response));

            return $response;
        }


        return [
            'avatar' => $user->getAvatar(),
            'form' => $form->createView(),
        ];
    }
}
