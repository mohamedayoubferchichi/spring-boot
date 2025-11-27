<?php

namespace App\Form;

use App\Document\Article;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ArticleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $categories = $options['categories'] ?? [];

        $builder
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('prix', IntegerType::class, ['label' => 'Prix'])
            ->add('category', ChoiceType::class, [
                'choices' => $categories,
                'choice_label' => function($cat) { return $cat ? $cat->getTitre() : ''; },
                'choice_value' => function($cat) { return $cat ? $cat->getId() : ''; },
                'placeholder' => 'Choisir une catégorie',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Article::class,
            'categories' => [],
        ]);
    }
}
