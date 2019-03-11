<?php

namespace MatutinoFilms\AdminBundle\Admin\System;

use MatutinoFilms\SystemBundle\MetaData\LookupCategory;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class LookupAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'system_lookup';
    protected $baseRoutePattern = 'system/lookup';

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('category')
            ->addIdentifier('label')
        ;
    }

    /**
     * @param FormMapper $formMapper
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
                ->add('category', ChoiceType::class, [
                    'choices' => LookupCategory::getChoices()
                ])
                ->add('label')
            ->end()
        ;
    }
}