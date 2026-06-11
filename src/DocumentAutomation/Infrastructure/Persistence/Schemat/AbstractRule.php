<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Schemat;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'rule')]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap([
    'stapling' => StaplingRule::class,
    'signature' => SignatureRule::class,
])]
abstract class AbstractRule
{
    #[ORM\Id]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    protected ?string $glueOperator = null;

    #[ORM\Column(length: 255)]
    protected ?string $comparisonOperator = null;

    #[ORM\Column(length: 255)]
    protected ?string $value = null;

    #[ORM\Column(type: 'string', length: 255, enumType: MetadataEnum::class)]
    protected MetadataEnum $metadata;

    #[ORM\ManyToOne(targetEntity: AbstractRuleConfig::class, inversedBy: 'rules')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?AbstractRuleConfig $config = null;

    public function __construct(
        int $id
    ) {
        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGlueOperator(): ?string
    {
        return $this->glueOperator;
    }

    public function setGlueOperator(string $glueOperator): static
    {
        $this->glueOperator = $glueOperator;

        return $this;
    }

    public function getComparisonOperator(): ?string
    {
        return $this->comparisonOperator;
    }

    public function setComparisonOperator(string $comparisonOperator): static
    {
        $this->comparisonOperator = $comparisonOperator;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getMetadata(): MetadataEnum
    {
        return $this->metadata;
    }

    public function setMetadata(MetadataEnum $metadata): static
    {
        $this->metadata = $metadata;

        return $this;
    }

    public function getConfig(): ?AbstractRuleConfig
    {
        return $this->config;
    }

    public function setConfig(?AbstractRuleConfig $config): static
    {
        $this->config = $config;

        return $this;
    }
}
