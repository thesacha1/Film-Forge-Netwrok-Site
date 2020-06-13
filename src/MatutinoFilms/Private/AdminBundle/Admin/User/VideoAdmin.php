<?php

namespace MatutinoFilms\AdminBundle\Admin\User;

use MatutinoFilms\UserBundle\MetaData\VideoSourceMetaData;
use MatutinoFilms\SystemBundle\MetaData\VideoTypeMetaData;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Presta\ImageBundle\Form\Type\ImageType;

class VideoAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'video';
    protected $baseRoutePattern = 'video';
    /**
     * @param DatagridMapper $datagridMapper
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('type')
        ;
    }

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('label')
            ->add('type')
            ->add('plugin')
            ->add('enabled')
            ->add('_action', null, array(
                'actions' => array(
                    'show' => array(),
                    'edit' => array(),
                    'delete' => array(),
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
            ->tab('Details')
                ->with('Name')
                    ->add('slug', HiddenType::class, [
                        'required' => false
                    ])
                    ->add('label', TextType::class)
                    ->add('type', ChoiceType::class, [
                        'choices' => VideoTypeMetaData::getVideoTypeOptions(),
                        'multiple' => false
                    ])
                    ->add('user')
                    ->add('enabled', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('link')
                    ->add('link', ChoiceType::class, [
                        'required' => false,
                        'choices' => [
                            'Use Source' => 'source',
                            'User Link' => 'link',
                            'None' => 'none',
                        ]
                    ])
                    ->add('linkType', TextType::class, [
                        'required' => false
                    ])
                    ->add('linkCode', TextType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Media')
                ->with('Video')
                    ->add('source', ChoiceType::class, [
                        'required' => false,
                        'choices' => VideoSourceMetaData::getVideoSourceOptions(),
                        'multiple' => false
                    ])
                    ->add('sourceId', TextType::class, [
                        'required' => false
                    ])
                    ->add('plugin', TextType::class, [
                        'required' => false
                    ])
                    ->add('code', TextType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Image')
                    ->add('imageObject', ImageType::class, [
                        'label' => 'Banner',
                        'required' => false,
                        'max_width' => 1265,
                        'max_height' => 710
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
            ->add('id')
            ->add('slug')
            ->add('label')
            ->add('type')
            ->add('code')
            ->add('enabled')
            ->add('updated')
            ->add('created')
        ;
    }

    public function prePersist($object)
    {
        $this->preUpdate($object);
    }

    public function preUpdate($object)
    {
        $object->setUser($object->getUser());
    }
}
