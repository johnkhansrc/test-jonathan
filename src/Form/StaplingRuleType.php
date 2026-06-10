<?php

namespace App\Form;

use App\Entity\StaplingRule;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StaplingRuleType extends AbstractRuleType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StaplingRule::class,
        ]);
    }
}