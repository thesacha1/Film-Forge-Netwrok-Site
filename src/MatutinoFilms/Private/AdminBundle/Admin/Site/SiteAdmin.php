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
        #$collection->add('refresh', 'refresh');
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
        $formMapper
            ->tab('Site')
                ->add('logoImage', VichImageType::class, [
                    'required' => false,
                    'allow_delete' => false
                ])
                ->add('title')
                ->add('welcome', 'sonata_simple_formatter_type', [
                    'format' => 'richhtml',
                    'attr' => [
                        'maxlength' => 250
                    ]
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
                    ->add('imdbType', ChoiceType::class, [
                        'choices' => [
                            'Person' => 'name',
                            'Company' => 'company'
                        ]
                    ])
                    ->add('imdbEnabled',CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Maintenance')
                ->add('maintenanceMode', CheckboxType::class, [
                    'required' => false
                ])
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