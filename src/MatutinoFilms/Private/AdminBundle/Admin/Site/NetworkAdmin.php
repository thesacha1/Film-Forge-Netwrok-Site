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
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class NetworkAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'network';
    protected $baseRoutePattern = 'network';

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

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->addIdentifier('title')
            ->add('maintenanceMode', null, [
                'editable' => true
            ])
            ->add('_action', null, array(
                'actions' => array(
                    'show' => array(),
                    'edit' => array(),
                ),
            ))
        ;
    }

    /**
     * @param FormMapper $formMapper
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $networkSites = $this->configurationPool->getContainer()->get('doctrine.orm.entity_manager')->getRepository('SiteBundle:Site')->findAll();
        $sites = [];
        foreach ($networkSites as $site) {
            $sites[$site->getTitle()] = $site->getId();
        }


        $formMapper
            ->tab('Network')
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
                ->add('networkBarEnabled', CheckboxType::class, [
                    'label' => 'Show Network Bar?',
                    'required' => false
                ])
                ->add('defaultSite', ChoiceType::class, [
                    'required' => true,
                    'choices' => $sites
                ])
            ->end()
            ->end()
            ->tab('Contact')
                ->with('Email')
                    ->add('email')
                ->end()
            ->end()
            ->tab('Legal')
                ->add('privacyPolicy', TextareaType::class, [
                    'required' => true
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
            ->add('defaultSite')
            ->add('welcome')
            ->add('about')
            ->add('email')
            ->add('maintenanceMode')
        ;
    }
}