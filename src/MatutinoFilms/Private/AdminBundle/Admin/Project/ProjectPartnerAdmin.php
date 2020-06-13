<?php

namespace MatutinoFilms\AdminBundle\Admin\Project;

use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollection;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class ProjectPartnerAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'project_partner';
    protected $baseRoutePattern = 'project/partner';
    protected $datagridValues = array(
        '_page' => 1,
        '_sort_order' => 'ASC',
        '_sort_by' => 'label',
    );
    protected function configureRoutes(RouteCollection $collection)
    {
       // $collection->add('move', $this->getRouterIdParameter().'/move/{position}');
    }

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('logo', 'partner_logo')
            ->add('label')
            ->add('enabled')
            ->add('_action', null, array(
                'actions' => array(
                    'edit' => array()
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
            ->add('label')
            ->add('logoImage', VichImageType::class, [
                'required' => false,
                'allow_delete' => true
            ])
            ->add('website')
            ->add('email')
            ->add('enabled')
        ;
    }

    /**
     * @param ShowMapper $showMapper
     */
    protected function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper
            ->add('label')
            ->add('logoImage', VichImageType::class)
            ->add('website')
            ->add('email')
            ->add('enabled')
        ;
    }
}
