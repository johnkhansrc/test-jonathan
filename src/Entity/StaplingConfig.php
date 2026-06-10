<?php

namespace App\Entity;

use App\Repository\StaplingConfigRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StaplingConfigRepository::class)]
final class StaplingConfig extends AbstractRuleConfig
{
}
