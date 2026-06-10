<?php

namespace App\Entity;

use App\Repository\SignatureConfigRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SignatureConfigRepository::class)]
final class SignatureConfig extends AbstractRuleConfig
{
}
