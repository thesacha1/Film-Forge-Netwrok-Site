<?php

namespace MatutinoFilms\AdminBundle\Admin\Project;

use MatutinoFilms\ProjectBundle\Entity\Project;
use MatutinoFilms\ProjectBundle\Entity\ProjectAudience;
use MatutinoFilms\ProjectBundle\Entity\ProjectFormat;
use MatutinoFilms\ProjectBundle\Entity\ProjectGenre;
use MatutinoFilms\ProjectBundle\Entity\ProjectRating;
use MatutinoFilms\ProjectBundle\Entity\ProjectStatus;
use MatutinoFilms\UserBundle\Entity\User;
use MatutinoFilms\UserBundle\Model\UserOrderModel;
use Presta\ImageBundle\Form\Type\ImageType;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Form\Type\ModelAutocompleteType;
use Sonata\AdminBundle\Form\Type\ModelType;
use Sonata\AdminBundle\Route\RouteCollection;
use Sonata\AdminBundle\Show\ShowMapper;
use Sonata\CoreBundle\Model\Metadata;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Form\Type\VichFileType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class ProjectAdmin extends AbstractAdmin
{
    protected $datagridValues = array(
        '_page' => 1,
        '_sort_order' => 'ASC',
        '_sort_by' => 'position',
    );

    protected $baseRouteName = 'project';
    protected $baseRoutePattern = 'project';

    protected function configureRoutes(RouteCollection $collection)
    {
        $collection->add('move', $this->getRouterIdParameter().'/move/{position}');
    }

    /**
     * @param DatagridMapper $datagridMapper
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('id')
            ->add('title')
            ->add('genres')
            ->add('rating')
            ->add('status')
            ->add('format')
            ->add('sites')
            //->add('private')
            ->add('archived')
            ->add('enabled')
        ;
    }

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('poster', 'project_poster')
            ->addIdentifier('title')
            ->add('rating')
            ->add('status')
            ->add('feature', null, array('editable' => true))
            //->add('private', null, array('editable' => true))
            ->add('archived',null, array('editable' => true))
            ->add('enabled', null, array('editable' => true))
            ->add('_action', null, array(
                'actions' => array(
                    'show' => array(),
                    'edit' => array(),
                    'delete' => array(),
                    'move' => array(
                        'template' => 'AdminBundle:Project:list_position.html.twig',
                        'enable_top_bottom_buttons' => true,
                        'enable_draggable_button' => true,
                    ),
                ),
            ))
        ;

    }

    /**
     * @param FormMapper $formMapper
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $dataVideoType = null;
        if ($this->getSubject()->getId()) {
            $dataVideoType = $this->getSubject()->getVideoType();
        }

        $personOrderDefault = UserOrderModel::ORDER_LAST_NAME;
        $personOrderOptions = UserOrderModel::$choices;

        $formMapper
            ->tab('Information')
                ->with('Title')
                    ->add('title', TextType::class)
                    ->add('subTitle', TextType::class, [
                        'required' => false
                    ])
                    ->add('slug', HiddenType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Synopsis')
                    ->add('logLine', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                    ])
                    ->add('synopsis', 'sonata_simple_formatter_type', [
                        'format' => 'richhtml',
                    ])
                ->end()
                ->with('Network')
                    ->add('sites', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => true,
                    ])
                ->end()
            ->end()
            ->tab('Microsite')
                ->add('micrositeEnabled', CheckboxType::class, [
                    'required' => false
                ])
                ->add('micrositeTemplateObject', VichFileType::class, [
                    'required' => false
                ])
                ->add('micrositeStyleObject', VichFileType::class, [
                    'required' => false
                ])
                ->add('micrositeScriptObject', VichFileType::class, [
                    'required' => false
                ])
                ->add('micrositeBackgroundObject', ImageType::class, [
                    'required' => false,
                    #'aspect_ratio' => '',
                   # 'cropper_options' => '', # (array): a list of options supported by cropper (default: ['autoCropArea' => 1])
                    'max_width' => '1920', # (int): the max width of the cropped image send to server (default: 320)
                    'max_height' => '1080', # (int): the max height of the cropped image send to server (default: 180)
                    #'preview_width' => '', # (int): the max width to use when displaying the image preview (default: 320)
                    #'preview_height' => '', # (int): the max height to use when displaying the image preview (default: 180)
                    #'download_uri' => '', # (string): the path where the image is located (default: null, automatically set)
                    #'download_link' => '', # (bool): whether the end user should be able to add a remote image by URL (default: true)
                    #'upload_mimetype' => '', # (string): format of the image to be uploaded (default: image/png)
                    #(Note: If choosen mimetype is not supported by browser it will silently fall back to image/png)
                    #'upload_quality' => '', #
                ])
            ->end()
            ->end()
            ->tab('Details')
                ->with('Release')
                    ->add('releaseDate', 'sonata_type_date_picker', [
                        'required' => false
                    ])
                    ->add('imdb', TextType::class, [
                        'required' => false
                    ])
                    ->add('imdbEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('website', TextType::class, [
                        'required' => false
                    ])
                    ->add('websiteEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('People')
                ->with('Directors')
                    ->add('directors', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => false,
                    ])
                    ->add('directorEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('directorOrder', ChoiceType::class, [
                        'empty_data' => $personOrderDefault,
                        'choices' => $personOrderOptions
                    ])
                ->end()
                ->with('Producers')
                    ->add('producers', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => false,
                    ])
                    ->add('producerEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('producerOrder', ChoiceType::class, [
                        'empty_data' => $personOrderDefault,
                        'choices' => $personOrderOptions
                    ])
                ->end()
                ->with('Actors')
                    ->add('actors', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => false
                    ])
                    ->add('actors2', ModelType::class, [
                        #'by_reference' => false,
                        'multiple' => true,
                        'required' => false,
                    ])
                    ->add('actorEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('actorOrder', ChoiceType::class, [
                        'empty_data' => $personOrderDefault,
                        'choices' => $personOrderOptions
                    ])
                ->end()
                ->with('Writers')
                    ->add('writers', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => false,
                    ])
                    ->add('writerEnabled', CheckboxType::class, [
                        'required' => false
                    ])
                    ->add('writerOrder', ChoiceType::class, [
                        'empty_data' => $personOrderDefault,
                        'choices' => $personOrderOptions
                    ])
                ->end()
            ->end()
            ->tab('Categories')
                ->with('Format')
                    ->add('format', 'sonata_type_model_list', array(
                        'btn_add'       => 'Add Format',      //Specify a custom label
                        'btn_list'      => 'button.list',     //which will be translated
                        'btn_delete'    => false,             //or hide the button.
                    ), array(
                        'placeholder' => 'No format selected'
                    ))
                ->end()
                ->with('Genre')
                    ->add('genres', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => false,
                    ])
                ->end()
                ->with('Audience')
                    ->add('audiences', null, [
                        'expanded' => false,
                        'by_reference' => false,
                        'multiple' => true,
                        'required' => false,
                    ])
                    ->add('rating', 'sonata_type_model_list', array(
                        'btn_add'       => 'Add Rating',      //Specify a custom label
                        'btn_list'      => 'button.list',     //which will be translated
                        'btn_delete'    => false,             //or hide the button.
                    ), array(
                        'placeholder' => 'No Rating selected'
                    ))
                ->end()
                ->with('Status')
                    ->add('status',  'sonata_type_model_list', array(
                        'btn_add'       => 'Add Status',      //Specify a custom label
                        'btn_list'      => 'button.list',     //which will be translated
                        'btn_delete'    => false,             //or hide the button.
                    ), array(
                        'placeholder' => 'No Status selected'
                    ))
                ->end()
            ->end()
            ->tab('Images')
                ->with('Poster')
                    /*->add('posterImage', ImageType::class, [
                        'required' => false,
                        'aspect_ratios' => null,
                        'cropper_options' => [
                            'autoCropArea' => 1,
                            'rotatable' => true,
                            'scalable' => true,
                            'zoomable' => true,
                            'zoomOnWheel' => true
                        ], # (array): a list of options supported by cropper (default: ['autoCropArea' => 1])
                        'max_width' => 510, # (int): the max width of the cropped image send to server (default: 320)
                        'max_height' => 710
                    ])*/
                    ->add('posterImage', VichImageType::class, [
                        'required' => false,
                        'allow_delete' => false
                    ])
                ->end()
                ->with('Video Placeholder')
                    /*->add('videoPlaceholderImage', ImageType::class, [
                        'required' => false,
                        'aspect_ratios' => null,
                        'cropper_options' => [
                            'autoCropArea' => 1,
                            'rotatable' => true,
                            'scalable' => true,
                            'zoomable' => true,
                            'zoomOnWheel' => true
                        ], # (array): a list of options supported by cropper (default: ['autoCropArea' => 1])
                        'max_width' => 1920, # (int): the max width of the cropped image send to server (default: 320)
                        'max_height' => 1080
                    ])*/
                    ->add('videoPlaceholderImage', VichImageType::class, [
                        'required' => false,
                        'allow_delete' => false
                    ])
                ->end()
            ->end()
            ->tab('Video')
                ->with('Type')
                    ->add('videoType', ChoiceType::class, [
                        'label' => 'Video Content',
                        'choices' => [
                            'Select Video Content' => 'placeholder',
                            'Placeholder' => 'placeholder',
                            'Vimeo' => 'vimeo',
                            'Youtube' => 'youtube',
                            'IMDB' => 'imdb'
                        ],
                        'data' => $dataVideoType
                    ])
                ->end()
                ->with('Video Code')
                    ->add('code', TextType::class, [
                        'required' => false
                    ])
                ->end()
            ->end()
            ->tab('Site Options')
                ->with('Feature on homepage?')
                    ->add('feature', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                // Only allow selected users to view project once signed in
                //->with('Private Project?')
                //    ->add('private', CheckboxType::class, [
                //        'required' => false
                //    ])
                //->end()
                ->with('Archived?')
                    ->add('archived', CheckboxType::class, [
                        'required' => false
                    ])
                ->end()
                ->with('Active on site?')
                    ->add('enabled', CheckboxType::class, [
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
            ;
    }

    /**
     * @param ShowMapper $showMapper
     */
    protected function configureShowFields(ShowMapper $showMapper)
    {
        $showMapper
            ->add('slug')
            ->add('title')
            ->add('subTitle')
            ->add('logLine')
            ->add('synopsis')
            ->add('genres')
            ->add('rating')
            ->add('posterImage')
            ->add('videoPlaceholderImage')
            ->add('vimeo')
            ->add('directors')
            ->add('actors')
            ->add('writers')
            ->add('status')
            ->add('feature')
            ->add('position')
            ->add('private')
            ->add('archived')
            ->add('enabled')
            ->add('created')
        ;
    }
}
