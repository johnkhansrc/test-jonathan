<?php

namespace App\Form;

use App\Entity\SignatureConfig;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SignatureConfigType extends AbstractRuleConfigType
{
    protected function getRuleEntryType(): string
    {
        return SignatureRuleType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SignatureConfig::class,
        ]);
    }
}