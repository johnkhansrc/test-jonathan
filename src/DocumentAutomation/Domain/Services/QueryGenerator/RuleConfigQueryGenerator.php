<?php

namespace App\DocumentAutomation\Domain\Services\QueryGenerator;

use App\DocumentAutomation\Domain\Model\Contract\RuleConfigInterface;
use App\DocumentAutomation\Domain\Model\Contract\RuleInterface;

class RuleConfigQueryGenerator
{
    private const VALUE_SEPARATOR = ' OU ';

    public function __construct(
        private readonly QueryBuilder $builder,
    ) {
    }

    public function generate(RuleConfigInterface $config): QueryInterface
    {
        $this->builder->reset();

        foreach ($config->rules() as $rule) {
            $this->processRule($rule);
        }

        return $this->builder->buildQuery();
    }

    private function processRule(RuleInterface $rule): void
    {
        $values = $this->parseRuleValues($rule);

        if (count($values) > 1) {
            $this->buildMultiValueQuery($rule, $values);

            return;
        }

        $this->buildSingleValueQuery($rule, $values[0] ?? '');
    }

    /**
     * @return list<string>
     */
    private function parseRuleValues(RuleInterface $rule): array
    {
        return array_values(array_filter(array_map(
            static fn (string $value): string => trim($value),
            explode(self::VALUE_SEPARATOR, (string) $rule->value())
        )));
    }

    /**
     * @param list<string> $values
     */
    private function buildMultiValueQuery(RuleInterface $rule, array $values): void
    {
        $glueOperator = $rule->glueOperator()->value;
        $comparisonOperator = $rule->comparisonOperator()->value;

        $this->builder->$glueOperator(
            $this->builder->or(
                function () use ($comparisonOperator, $rule, $values): void {
                    foreach ($values as $value) {
                        $this->builder->$comparisonOperator($rule->metadata(), $value);
                    }
                }
            )
        );
    }

    private function buildSingleValueQuery(RuleInterface $rule, string $value): void
    {
        $glueOperator = $rule->glueOperator()->value;
        $comparisonOperator = $rule->comparisonOperator()->value;

        $this->builder->$glueOperator(
            $this->builder->$comparisonOperator($rule->metadata(), $value)
        );
    }
}
