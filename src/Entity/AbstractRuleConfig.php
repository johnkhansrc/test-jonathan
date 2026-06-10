<?php

namespace App\Entity;

use App\RuleEngine\RuleConfigInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'rule_config')]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap([
    'stapling' => StaplingConfig::class,
    'signature' => SignatureConfig::class,
])]
abstract class AbstractRuleConfig implements RuleConfigInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    protected ?string $slug = null;

    #[ORM\Column(length: 255)]
    protected ?string $name = null;

    /**
     * @var Collection<int, AbstractRule>
     */
    #[ORM\OneToMany(
        targetEntity: AbstractRule::class,
        mappedBy: 'config',
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    protected Collection $rules;

    public function __construct()
    {
        $this->rules = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return non-empty-string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * @param string $slug non-empty-string
     */
    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @return non-empty-string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string $name non-empty-string
     */
    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, AbstractRule>
     */
    public function getRules(): Collection
    {
        return $this->rules;
    }

    public function addRule(AbstractRule $rule): static
    {
        if (!$this->rules->contains($rule)) {
            $this->rules->add($rule);
            $rule->setConfig($this);
        }

        return $this;
    }

    public function removeRule(AbstractRule $rule): static
    {
        if ($this->rules->removeElement($rule)) {
            if ($rule->getConfig() === $this) {
                $rule->setConfig(null);
            }
        }

        return $this;
    }
}
