<?php

namespace App\QueryGenerator;

use App\Query\QueryBuilder;
use App\Query\QueryInterface;
use App\RuleEngine\RuleConfigInterface;
use App\RuleEngine\RuleInterface;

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

        foreach ($config->getRules() as $rule) {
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
            explode(self::VALUE_SEPARATOR, (string) $rule->getValue())
        )));
    }

    /**
     * @param list<string> $values
     */
    private function buildMultiValueQuery(RuleInterface $rule, array $values): void
    {
        $glueOperator = $rule->getGlueOperator();
        $comparisonOperator = $rule->getComparisonOperator();

        $this->builder->$glueOperator(
            $this->builder->or(
                function () use ($comparisonOperator, $rule, $values): void {
                    foreach ($values as $value) {
                        $this->builder->$comparisonOperator($rule->getMetadata(), $value);
                    }
                }
            )
        );
    }

    private function buildSingleValueQuery(RuleInterface $rule, string $value): void
    {
        $glueOperator = $rule->getGlueOperator();
        $comparisonOperator = $rule->getComparisonOperator();

        $this->builder->$glueOperator(
            $this->builder->$comparisonOperator($rule->getMetadata(), $value)
        );
    }
}
