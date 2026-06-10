<?php

namespace App\Form;

use App\Entity\StaplingConfig;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StaplingConfigType extends AbstractRuleConfigType
{
    protected function getRuleEntryType(): string
    {
        return StaplingRuleType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StaplingConfig::class,
        ]);
    }
}