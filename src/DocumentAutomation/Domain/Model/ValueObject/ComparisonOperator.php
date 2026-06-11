<?php

namespace App\DocumentAutomation\Domain\Model\ValueObject;

enum ComparisonOperator: string
{
    case OPERATOR_EQUAL = 'eq';
    case OPERATOR_NOT_EQUAL = 'neq';
    case OPERATOR_GREATER = 'gt';
    case OPERATOR_GREATER_OR_EQUAL = 'gte';
    case OPERATOR_LOWER = 'lt';
    case OPERATOR_LOWER_OR_EQUAL = 'lte';
}