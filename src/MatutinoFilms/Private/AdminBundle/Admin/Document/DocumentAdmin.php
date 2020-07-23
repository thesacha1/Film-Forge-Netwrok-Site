<?php

namespace MatutinoFilms\AdminBundle\Admin\Document;

use MatutinoFilms\DocumentBundle\Entity\Document;
use MatutinoFilms\DocumentBundle\Entity\DocumentType;
use MatutinoFilms\DocumentBundle\MetaData\DocumentMimeTypeMetaData;
use MatutinoFilms\ProjectBundle\Entity\Project;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Vich\UploaderBundle\Form\Type\VichFileType;

/**
 * Class DocumentAdmin
 * @package MatutinoFilms\AdminBundle\Admin\Document
 */
class DocumentAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'document';
    protected $baseRoutePattern = 'document';

    /**
     * @param DatagridMapper $datagridMapper
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('title')
            ->add('type')
            ->add('enabled')
            ->add('created')
        ;
    }

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('title')
            ->add('type')
            ->add('enabled', null, array('editable' => true))
            ->add('created')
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
        $isEdit = (boolean) $this->getSubject()->getId();

        $formMapper
            ->add('slug', HiddenType::class, [
                'required' => false
            ])
            ->add('type',  EntityType::class, [
                'class' => DocumentType::class,
                'choice_label' => 'label',
                'choice_value' => 'id'
            ])
            ->add('fileObject', VichFileType::class, [
                'required' => ($isEdit ? false : true)
            ])
            ->add('project',  EntityType::class, [
                'class' => Project::class,
                'choice_label' => 'title',
                'choice_value' => 'id'
            ])

            ->add('enabled', CheckboxType::class, [
                'required' => false
            ])
            ->add('users', null, [
                'expanded' => false,
                'by_reference' => false,
                'multiple' => true
            ])
            ->add('lockUser', CheckboxType::class, [
                'required' => false
            ])
            ->add('password', 'text', [
                'required' => false,
                'data' => ''
            ])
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
            ->add('title')
            ->add('type')
            ->add('file')
            ->add('enabled')
            ->add('updated')
            ->add('created')
        ;
    }

    /**
     * @param mixed $object
     */
    public function prePersist($object)
    {
        $this->setTitle($object);
        $this->setFileType($object);

    }

    /**
     * @param mixed $object
     */
    public function preUpdate($object)
    {
        $this->setTitle($object);
        if($object->getFileObject()) {
            $this->setFileType($object);
        }
    }

    /**
     * @param Document $object
     */
    private function setTitle(Document $object)
    {
        $object->setTitle($object->getProject()->getTitle() . ' - ' . $object->getType());
    }

    /**
     * @param Document $object
     */
    private function setFileType(Document $object)
    {
        $fileType = DocumentMimeTypeMetaData::getFileType($object->getFileObject());

        $object->setFileType($fileType);
    }
}
