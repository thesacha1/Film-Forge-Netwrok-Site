<?php
/**
 * Created by PhpStorm.
 * User: development
 * Date: 15/11/17
 * Time: 9:44 PM
 */

namespace MatutinoFilms\UserBundle\Form\Type;

use Ivory\CKEditorBundle\Form\Type\CKEditorType;
use MatutinoFilms\UserBundle\Entity\User;
use Sonata\CoreBundle\Form\Type\DatePickerType;
use Sonata\UserBundle\Model\UserInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Vich\UploaderBundle\Form\Type\VichFileType;

class ProfileType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('avatarObject', VichFileType::class, [
                'required' => false,
                'label' => 'Profile Picture'
            ])
            ->add('email', EmailType::class, [
                'required' => true,
                'label' => 'Email'
            ])
            ->add('emailEnabled', CheckboxType::class, [
                'required' => false,
                'label' => 'Show Email?'
            ])
            ->add('gender', ChoiceType::class, array(
                'required' => true,
                'choices' => array(
                    UserInterface::GENDER_FEMALE => 'gender_female',
                    UserInterface::GENDER_MALE => 'gender_male',
                ),
            ))
            ->add('firstname', TextType::class, [
                'required' => true,
                'attr' => [
                    'class' => 'form-control form-control-sm float-left col-3',
                    'placeholder' => 'First Name'
                ]
            ])
            ->add('lastname', TextType::class, [
                'required' => true,
                'attr' => [
                    'class' => 'form-control form-control-sm float-left col-3',
                    'placeholder' => 'First Name'
                ]
            ])
            ->add('dateOfBirth', DatePickerType::class, array(
                'required' => false,
                'widget' => 'single_text',
            ))
            ->add('website', UrlType::class, array(
                'required' => false,
            ))
            ->add('websiteEnabled', CheckboxType::class, array(
                'required' => false,
            ))
            ->add('shortBiography', CKEditorType::class, [
                'required' => false,
                'label' => 'Biography (Short)',
                'attr' => [
                    'maxlength' => 512
                ]
            ])
            ->add('biography', TextareaType::class, array(
                'required' => false,
            ))
            ->add('locale', ChoiceType::class, array(
                'required' => false,
            ))
            ->add('timezone', ChoiceType::class, array(
                'required' => false,
            ))
            ->add('phone', TextType::class, array(
                'required' => false,
            ))
            ->add('phone_enabled', CheckboxType::class, array(
                'required' => false,
            ))
            ->add('phone', TextType::class, array(
                'required' => false,
            ))
            ->add('phone_enabled', CheckboxType::class, array(
                'required' => false,
            ))
            ->add('facebook', TextType::class, array(
                'required' => false,
            ))
            ->add('facebook_enabled', CheckboxType::class, array(
                'required' => false,
            ))

            ->add('twitter', TextType::class, array(
                'required' => false,
            ))
            ->add('twitter_enabled', CheckboxType::class, array(
                'required' => false,
            ))

            ->add('instagram', TextType::class, array(
                'required' => false,
            ))
            ->add('instagram_enabled', CheckboxType::class, array(
                'required' => false,
            ))

            ->add('vimeo', TextType::class, array(
                'required' => false,
            ))
            ->add('vimeo_enabled', CheckboxType::class, array(
                'required' => false,
            ))

            ->add('youtube', TextType::class, array(
                'required' => false,
            ))
            ->add('youtube_enabled', CheckboxType::class, array(
                'required' => false,
            ))

            ->add('linked_in', TextType::class, array(
                'required' => false,
            ))
            ->add('linked_in_enabled', CheckboxType::class, array(
                'required' => false,
            ))

            ->add('imdb', TextType::class, array(
                'required' => false,
            ))
            ->add('imdb_enabled', CheckboxType::class, array(
                'required' => false,
            ))
        ;
    }

    /**
     * {@inheritdoc}
     */
   /* public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => User::class,
        ));
    }*/

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'mf_user_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function getName()
    {
        return $this->getBlockPrefix();
    }
}
