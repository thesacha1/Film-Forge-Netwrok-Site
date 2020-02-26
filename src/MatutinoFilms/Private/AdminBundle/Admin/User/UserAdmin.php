<?php

/*
 * This file is part of the Sonata Project package.
 *
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace MatutinoFilms\AdminBundle\Admin\User;

use Comur\ImageBundle\Form\Type\CroppableImageType;
use MatutinoFilms\AdminBundle\Naming\AvatarFileNamer;
use Presta\ImageBundle\Form\Type\ImageType;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\UserBundle\Admin\Entity\UserAdmin as BaseUserAdmin;
use Sonata\UserBundle\Form\Type\UserGenderListType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\LocaleType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class UserAdmin extends BaseUserAdmin
{
    protected $translationDomain = 'admin';
    protected $baseRouteName = 'user';
    protected $baseRoutePattern = 'user';
    /**
     * {@inheritdoc}
     */
    protected function configureFormFields(FormMapper $formMapper) :void
    {
        // define group zoning
        $formMapper
            ->tab('User')
                ->with('Profile', array('class' => 'col-md-6'))->end()
                ->with('General', array('class' => 'col-md-6'))->end()
                ->with('Social', array('class' => 'col-md-6'))->end()
            ->end()
            ->tab('Security')
                ->with('Status', array('class' => 'col-md-4'))->end()
                ->with('Groups', array('class' => 'col-md-4'))->end()
                ->with('Keys', array('class' => 'col-md-4'))->end()
                ->with('Roles', array('class' => 'col-md-12'))->end()
            ->end();

        $now = new \DateTime();

        // NEXT_MAJOR: Keep FQCN when bumping Symfony requirement to 2.8+.
        if (method_exists('Symfony\Component\Form\AbstractType', 'getBlockPrefix')) {
            $textType = 'Symfony\Component\Form\Extension\Core\Type\TextType';
            $datePickerType = 'Sonata\CoreBundle\Form\Type\DatePickerType';
            $urlType = 'Symfony\Component\Form\Extension\Core\Type\UrlType';
            $userGenderType = 'Sonata\UserBundle\Form\Type\UserGenderListType';
            $localeType = 'Symfony\Component\Form\Extension\Core\Type\LocaleType';
            $timezoneType = 'Symfony\Component\Form\Extension\Core\Type\TimezoneType';
            $modelType = 'Sonata\AdminBundle\Form\Type\ModelType';
            $securityRolesType = 'Sonata\UserBundle\Form\Type\SecurityRolesType';
        } else {
            $textType = 'text';
            $datePickerType = 'sonata_type_date_picker';
            $urlType = 'url';
            $userGenderType = 'sonata_user_gender';
            $localeType = 'locale';
            $timezoneType = 'timezone';
            $modelType = 'sonata_type_model';
            $securityRolesType = 'sonata_security_roles';
        }

        $avatarPath = $this->getConfigurationPool()->getContainer()->getParameter('vich_uploader.mappings')['user_avatar']['upload_destination'] .'/uploads';
        $avatarUrl = $this->getConfigurationPool()->getContainer()->getParameter('vich_uploader.mappings')['user_avatar']['uri_prefix'];
        //var_dump($avatarPath);exit;

        $formMapper
            ->tab('User')
                ->with('General')
                   /* ->add('avatarObject', ImageType::class, [
                        'required' => false,
                        'aspect_ratios' => 1,
                        'cropper_options' => [
                            'aspectRatio' => 1,
                            'autoCropArea' => 1,
                            'rotatable' => true,
                            'scalable' => true,
                            'zoomable' => true,
                            'zoomOnWheel' => true
                        ], # (array): a list of options supported by cropper (default: ['autoCropArea' => 1])
                        'max_width' => 500, # (int): the max width of the cropped image send to server (default: 320)
                        'max_height' => 500,
                        'preview_width' => 500, # (int): the max width of the cropped image send to server (default: 320)
                        'preview_height' => 500,
                        'upload_mimetype' => 'image/jpg'
                    ])*/
                   ->add('avatarObject', VichImageType::class, [
                       'required' => false,
                       'allow_delete' => false,
                       'label' => 'Profile Picture'
                    ])
                    ->add('username', TextType::class, [
                        'label' => 'Username'
                    ])
                    ->add('email', EmailType::class, [
                        'label' => 'Email'
                    ])
                    ->add('emailEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Email?'
                    ])
                    ->add('plainPassword', TextType::class, [
                        'required' => (!$this->getSubject() || is_null($this->getSubject()->getId())),
                        'label' => 'Password'
                    ])
                ->end()
                ->with('Profile')
                    ->add('profileEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Profile?'
                    ])
                    ->add('claimed', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Profile Claimed?'
                    ])
                    ->add('searchEngineVisible', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show in sitemap'
                    ])
                    ->add('dateOfBirth', 'sonata_type_date_picker', [
                        'required' => false,
                        'label' => 'Date of Birth'
                    ])
                    ->add('firstname', TextType::class, [
                        'required' => false,
                        'label' => 'First Name'
                    ])
                    ->add('lastname', TextType::class, [
                        'required' => false,
                        'label' => 'Last Name'
                    ])
                    ->add('shortBiography', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                        'required' => false,
                        'label' => 'Biography (Short)',
                        'attr' => [
                            'maxlength' => 512
                        ]
                    ])
                    ->add('biography', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                        'required' => false,
                        'label' => 'Biography'
                    ])
                    ->add('gender', ChoiceType::class, [
                        'required' => true,
                        'choices' => [
                            'Male' => 'm',
                            'Female' => 'f'
                        ],
                        'label' => 'Gender',

                    ])
                    ->add('locale', LocaleType::class, [
                        'required' => false,
                        'label' => 'Language'
                    ])
                    ->add('timezone', TimezoneType::class, [
                        'required' => false,
                        'label' => 'Timezone'
                    ])
                    ->add('phone', TextType::class, [
                        'required' => false,
                        'label' => 'Phone'
                    ])
                    ->add('phoneEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Phone?'
                    ])
                ->end()
            ->end()
            ->tab('Social')
                ->with('Sites')
                    ->add('website', $urlType, [
                        'required' => false,
                        'label' => 'Website'
                    ])
                    ->add('websiteEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Website?'
                    ])
                    ->add('facebook', TextType::class, [
                        'required' => false,
                        'label' => 'Facebook'
                    ])
                    ->add('facebookEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Facebook?'
                    ])
                    ->add('twitter', TextType::class, [
                        'required' => false,
                        'label' => 'Twitter'
                    ])
                    ->add('twitterEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Twitter?'
                    ])
                    ->add('vimeo', TextType::class, [
                        'required' => false,
                        'label' => 'Vimeo'
                    ])
                    ->add('vimeoEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Vimeo?'
                    ])
                    ->add('youtube', TextType::class, [
                        'required' => false,
                        'label' => 'YouTube'
                    ])
                    ->add('youtubeEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show YouTube?'
                    ])
                    ->add('instagram', TextType::class, [
                        'required' => false,
                        'label' => 'Instagram'
                    ])
                    ->add('instagramEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show Instagram?'
                    ])
                    ->add('linkedIn', TextType::class, [
                        'required' => false,
                        'label' => 'LinkedIn'
                    ])
                    ->add('linkedInEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show LinkedIn?'
                    ])
                    ->add('imdb', TextType::class, [
                        'required' => false,
                        'label' => 'IMDB'
                    ])
                    ->add('imdbEnabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Show IMDB?'
                    ])
                ->end()
                /*->with('Videos')
                    ->add('videos', 'sonata_type_collection', array(
                        'by_reference' => false
                    ), array(
                        'edit' => 'inline',
                        'inline' => 'table',
                        'sortable' => 'id',
                    ))
                ->end()*/
            ->end()
            ->tab('Security')
                ->with('Status')
                    ->add('enabled', CheckboxType::class, [
                        'required' => false,
                        'label' => 'Enabled'
                    ])
                ->end()
                ->with('Groups')
                    ->add('groups', $modelType, [
                        'required' => false,
                        'expanded' => true,
                        'multiple' => true,
                        'label' => 'Group'
                    ])
                ->end()
                ->with('Roles')
                    ->add('roles', $securityRolesType, [
                        'label' => 'Roles',
                        'expanded' => true,
                        'multiple' => true,
                        'required' => false,
                    ])
                ->end()
                /*->with('Keys')
                    ->add('token', null, array('required' => false))
                    ->add('twoStepVerificationCode', null, array('required' => false))
                ->end()*/
            ->end();

    }
}
