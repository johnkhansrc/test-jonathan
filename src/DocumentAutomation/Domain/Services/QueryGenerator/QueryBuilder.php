<?php

namespace App\DocumentAutomation\Domain\Services\QueryGenerator;

use Symfony\Component\String\UnicodeString;

class QueryBuilder
{
    /**
     * @var list<string>
     */
    private array $statements = [];

    public function reset(): self
    {
        $this->statements = [];

        return $this;
    }

    public function eq(
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): self {
        $this->addStatement("=", $column, $value);

        return $this;
    }

    public function neq(
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): self {
        $this->addStatement("<>", $column, $value);

        return $this;
    }

    public function gt(
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): self {
        $this->addStatement(">", $column, $value);

        return $this;
    }

    public function gte(
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): self {
        $this->addStatement(">=", $column, $value);

        return $this;
    }

    public function lt(
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): self {
        $this->addStatement("<", $column, $value);

        return $this;
    }

    public function lte(
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): self {
        $this->addStatement("<=", $column, $value);

        return $this;
    }

    public function and(mixed ...$statements): self
    {
        $this->glue(array_values($statements), " AND ");

        return $this;
    }

    public function or(mixed ...$statements): self
    {
        $this->glue(array_values($statements), " OR ");

        return $this;
    }

    public function buildQuery(): QueryInterface
    {
        if (!empty($this->statements)) {
            $firstStatement = trim(new UnicodeString($this->statements[0]));
            $parts = explode(' ', $firstStatement);

            if ($parts[0] === "AND" || $parts[0] === "OR") {
                unset($parts[0]);
            }

            $this->statements[0] = implode(' ', $parts);
        }

        return (new Query())->setQuery(implode("", $this->statements));
    }

    private function fetchFormat(
        string $operator,
        string|int|float|bool|\DateTimeInterface $value
    ): string {
        $format = '%s ' . $operator . ' ';

        if ($value instanceof \DateTimeInterface) {
            return $format . '%s';
        }

        if (is_bool($value)) {
            return $format . '%s';
        }

        return $format . (is_numeric($value) ? '%s' : '"%s"');
    }

    private function addStatement(
        string $operator,
        string|\BackedEnum $column,
        string|int|float|bool|\DateTimeInterface $value
    ): void {
        if ($column instanceof \BackedEnum) {
            $column = $column->value;
        }

        $format = $this->fetchFormat($operator, $value);

        if ($value instanceof \DateTimeInterface) {
            $this->statements[] = sprintf($format, $column, $value->format('m/d/Y'));

            return;
        }

        if (is_bool($value)) {
            $value = $value ? "true" : "false";
        }

        $this->statements[] = sprintf($format, $column, $value);
    }

    /**
     * @param list<mixed> $statements
     */
    private function glue(array $statements, string $separator): void
    {
        if (count($statements) === 1 && !is_callable($statements[0])) {
            $this->addStatementOperator($separator);

            return;
        }

        $this->combine($separator, $statements);
    }

    private function addStatementOperator(string $separator): void
    {
        $statement = array_pop($this->statements);

        $this->statements[] = sprintf(" %s %s", trim($separator), $statement);
    }

    /**
     * @param list<mixed> $statements
     */
    private function combine(string $separator, array $statements): void
    {
        $queries = [];

        foreach ($statements as $index => $statement) {
            if ($statement instanceof QueryInterface) {
                $queries[] = $statement->getQuery();
                unset($statements[$index]);

                continue;
            }

            if (is_string($statement)) {
                $queries[] = $statement;
                unset($statements[$index]);

                continue;
            }

            if (is_callable($statement)) {
                $actualStatements = $this->statements;
                $statement();

                $queries = array_merge(
                    $queries,
                    array_values(array_diff($this->statements, $actualStatements))
                );

                $this->statements = $actualStatements;
                unset($statements[$index]);

                continue;
            }

            if (!$statement instanceof self) {
                unset($statements[$index]);
            }
        }

        $statements = array_values($statements);
        $statementsNumber = count($statements);
        $storedStatementsNumber = count($this->statements);
        $lastPopIndex = $storedStatementsNumber - $statementsNumber;

        $toCombineStatements = [];

        for ($i = $storedStatementsNumber; $i > $lastPopIndex; $i--) {
            $statement = array_pop($this->statements);

            if ($statement !== null) {
                $toCombineStatements[] = $statement;
            }
        }

        $toCombine = array_merge($toCombineStatements, $queries);

        $this->statements[] = sprintf("(%s)", implode($separator, $toCombine));
    }
}
