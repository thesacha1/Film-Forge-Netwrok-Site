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
use Symfony\Component\Form\Extension\Core\Type\LocaleType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class UserAdmin extends BaseUserAdmin
{
    protected $baseRouteName = 'user';
    protected $baseRoutePattern = 'user';
    /**
     * {@inheritdoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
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
                    ->add('avatarObject', ImageType::class, [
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
                    ])
                    ->add('username')
                    ->add('email')
                    ->add('emailEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('plainPassword', TextType::class, array(
                        'required' => (!$this->getSubject() || is_null($this->getSubject()->getId())),
                    ))
                ->end()
                ->with('Profile')
                    ->add('dateOfBirth', 'sonata_type_date_picker', [
                        'required' => false
                    ])
                    ->add('firstname', TextType::class, [
                        'required' => false
                    ])
                    ->add('lastname', TextType::class, [
                        'required' => false
                    ])
                    ->add('shortBiography', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                        'required' => false
                    ])
                    ->add('biography', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                        'required' => false
                    ])
                    ->add('gender', UserGenderListType::class, [
                        'required' => true,
                        'translation_domain' => $this->getTranslationDomain(),
                    ])
                    ->add('locale', LocaleType::class, [
                        'required' => false
                    ])
                    ->add('timezone', TimezoneType::class, [
                        'required' => false
                    ])
                    ->add('phone', TextType::class, [
                        'required' => false
                    ])
                    ->add('phoneEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Social')
                    ->add('website', $urlType, [
                        'required' => false
                    ])
                    ->add('websiteEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('facebook', null, array('required' => false))
                    ->add('facebookEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('twitter', null, array('required' => false))
                    ->add('twitterEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('vimeo', null, array('required' => false))
                    ->add('vimeoEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('youtube', null, array('required' => false))
                    ->add('youtubeEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('instagram', null, array('required' => false))
                    ->add('instagramEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('linkedIn', null, array('required' => false))
                    ->add('linkedInEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('imdb', null, array('required' => false))
                    ->add('imdbEnabled', CheckboxType::class, [
                        'required' => false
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
                    ->add('enabled', null, array('required' => false))
                ->end()
                ->with('Groups')
                    ->add('groups', $modelType, array(
                        'required' => false,
                        'expanded' => true,
                        'multiple' => true,
                    ))
                ->end()
                ->with('Roles')
                    ->add('roles', $securityRolesType, array(
                        'label' => 'form.label_roles',
                        'expanded' => true,
                        'multiple' => true,
                        'required' => false,
                    ))
                ->end()
                ->with('Keys')
                    ->add('token', null, array('required' => false))
                    ->add('twoStepVerificationCode', null, array('required' => false))
                ->end()
            ->end();

    }
}
