<?php

namespace MatutinoFilms\AdminBundle\Admin\Site;

use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollection;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Form\Type\VichFileType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class SiteAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'site';
    protected $baseRoutePattern = 'site';
    /**
     * @param DatagridMapper $datagridMapper
     */
    /*protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('title')
            ->add('about')
            ->add('address')
            ->add('telephone')
            ->add('mobile')
            ->add('email')
            ->add('twitter')
            ->add('facebook')
            ->add('maintenanceMode')
            ->add('twitterEnabled')
            ->add('facebookEnabled')
            ->add('emailEnabled')
            ->add('telephoneEnabled')
            ->add('mobileEnabled')
        ;
    }*/

    protected function configureRoutes(RouteCollection $collection)
    {

    }

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->addIdentifier('title')
            ->add('loginEnabled', null, [
                'editable' => true
            ])
            ->add('documentEnabled', null, [
                'editable' => true
            ])
            ->add('searchEnabled', null, [
                'editable' => true
            ])
            ->add('enabled', null, [
                'editable' => true
            ])
            /*->add('about')
            ->add('address')
            ->add('telephone')
            ->add('mobile')
            ->add('email')
            ->add('twitter')
            ->add('facebook')
            ->add('maintenanceMode')
            ->add('twitterEnabled')
            ->add('facebookEnabled')
            ->add('emailEnabled')
            ->add('telephoneEnabled')
            ->add('mobileEnabled')*/
            ->add('_action', null, array(
                'actions' => array(
                    'show' => array(),
                    'edit' => array(),
                    /*'refresh' => array(
                        'template' => 'AdminBundle:Site:list__action_refresh.html.twig'
                    )*/
                ),
            ))
        ;
    }

    /**
     * @param FormMapper $formMapper
     */
    protected function configureFormFields(FormMapper $formMapper)
    {

        $themes = $this->getConfigurationPool()->getContainer()->getParameter('liip_theme.themes');
        $themeChoices = [];
        foreach($themes as $theme)
        {
            $themeChoices[$theme] = $theme;
        }

        $formMapper
            ->tab('Site')
                ->add('logoImage', VichImageType::class, [
                    'required' => false,
                    'allow_delete' => false
                ])
                ->add('favicon', FileType::class, [
                    'mapped' => false,
                    'required' => false
                ])
                ->add('title')
                ->add('welcome', 'sonata_simple_formatter_type', [
                    'format' => 'richhtml',
                    'attr' => [
                        'maxlength' => 250
                    ]
                ])
                ->add('welcomeMetaEnabled', CheckboxType::class, [
                    'required' => false
                ])
                ->add('about', 'sonata_simple_formatter_type', [
                    'format' => 'richhtml',
                ])
                ->add('enabled')
                ->add('url')
                ->add('urlDev')
                ->add('urlStage')
                ->add('loginEnabled', CheckboxType::class, [
                    'required' => false
                ])
                ->add('documentEnabled', CheckboxType::class, [
                    'required' => false
                ])
                ->add('searchEnabled', CheckboxType::class, [
                    'required' => false
                ])
                ->add('allowProfileClaim', CheckboxType::class, [
                    'required' => false,
                    'label' => 'Allow Profile Claim?'
                ])
            ->end()
            ->end()
            ->tab('Landing Page')
                ->add('landingPageProjectEnabled', CheckboxType::class, [
                    'required' => false
                ])
                ->add('landingPageProject', null, [
                    'required' => false
                ])
            ->end()
            ->end()
            ->tab('Contact')
                ->with('Address')
                    ->add('address', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                    ])
                ->end()
                ->with('Phone')
                    ->add('telephone')
                    ->add('telephoneEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('mobile')
                    ->add('mobileEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Email')
                    ->add('email')
                    ->add('emailEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('AppearIn')
                    ->add('appearIn')
                    ->add('appearInEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Template')
                ->with('Header')
                    ->add('template', ChoiceType::class, [
                        'choices' => $themeChoices,
                        'required' => true
                    ])
                    /*->add('headerType', ChoiceType::class, [
                        'choices' => [
                            'Images' => 'images',
                            'Video' => 'video'
                        ],
                        'empty_data' => 'images'
                    ])*/
                    ->add('headerType', HiddenType::class, [
                        'data' => 'images'
                    ])
                    ->add('headerImage1', FileType::class, [
                        'mapped' => false,
                        'required' => false
                    ])
                    ->add('headerImage1Order', HiddenType::class, [
                        'mapped' => false,
                        'required' => false,
                        'data' => '1'
                    ])
                    ->add('headerImage2', FileType::class, [
                        'mapped' => false,
                        'required' => false
                    ])
                    ->add('headerImage2Order', HiddenType::class, [
                        'mapped' => false,
                        'required' => false,
                        'data' => '1'
                    ])
                    ->add('headerImage3', FileType::class, [
                        'mapped' => false,
                        'required' => false
                    ])
                    ->add('headerImage3Order', HiddenType::class, [
                        'mapped' => false,
                        'required' => false,
                        'data' => '1'
                    ])
                    ->add('headerImage4', FileType::class, [
                        'mapped' => false,
                        'required' => false
                    ])
                    ->add('headerImage4Order', HiddenType::class, [
                        'mapped' => false,
                        'required' => false,
                        'data' => '1'
                    ])
                    ->add('headerImage5', FileType::class, [
                        'mapped' => false,
                        'required' => false
                    ])
                    ->add('headerImage5Order', HiddenType::class, [
                        'mapped' => false,
                        'required' => false,
                        'data' => '1'
                    ])
                ->end()
                ->with('Footer')
                    ->add('footerEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Social Media')
                ->with('Twitter')
                    ->add('twitter')
                    ->add('twitterEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Facebook')
                    ->add('facebook')
                    ->add('facebookEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('IMDB')
                    ->add('imdb')
                    ->add('imdbType', HiddenType::class, [
                        'data' => 'company'
                    ])
                    ->add('imdbEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Instagram')
                    ->add('instagram')
                    ->add('instagramEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Analytics')
                ->with('Google')
                    ->add('googleAnalytics', TextType::class, [
                        'required' => false
                    ])
                    ->add('googleAnalyticsEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Meta Tags')
                ->add('metaKeywords', TextType::class, [
                    'required' => false
                ])
                ->add('metaDescription', TextType::class, [
                    'required' => false,
                    'attr' => [
                        'maxlength' => 150
                    ]
                ])
                ->add('metaRobots', ChoiceType::class, [
                    'multiple' => true,
                    'choices' => [
                        'index' => 'index',
                        'noindex' => 'noindex',
                        'follow' => 'follow',
                        'nofollow' => 'nofollow',
                        'all' => 'all',
                        'noimageindex' => 'noimageindex',
                        'noarchive' => 'noarchive',
                        'nocache' => 'nocache',
                        'nosnippet' => 'nosnippet',
                        'notranslate' => 'notranslate',
                        'noyaca' => 'noyaca',
                        'noydir' => 'noydir'
                    ],
                    'required' => false
                ])
            ->end()
            ->end()
            ->tab('Settings')
                ->with('Maintenance')
                    ->add('maintenanceMode', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Protected')
                    ->add('password', 'repeated', [
                        'required' => false,
                        'type' => 'password',
                        'options' => ['translation_domain' => 'FOSUserBundle'],
                        'first_options' => ['label' => 'form.password'],
                        'second_options' => ['label' => 'form.password_confirmation'],
                        'invalid_message' => 'fos_user.password.mismatch',
                    ])
                    ->add('passwordEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
        ;
    }

    /**
     * @param ShowMapper $showMapper
     */
    protected function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper
            ->add('title')
            ->add('about')
            ->add('address')
            ->add('telephone')
            ->add('mobile')
            ->add('email')
            ->add('twitter')
            ->add('facebook')
            ->add('maintenanceMode')
            ->add('twitterEnabled')
            ->add('facebookEnabled')
            ->add('emailEnabled')
            ->add('telephoneEnabled')
            ->add('mobileEnabled')
        ;
    }
}