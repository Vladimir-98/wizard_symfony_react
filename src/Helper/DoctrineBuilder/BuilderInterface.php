<?php

namespace App\Helper\DoctrineBuilder;

interface BuilderInterface
{
    const JOIN = 'join';
    const LIMIT = 'limit';
    const WHERE = 'where';
    const ALIAS = 'alias';
    const OFFSET = 'offset';
    const PARAMS = 'params';
    const SELECT = 'select';
    const ORDER_BY = 'orderBy';
    const GROUP_BY = 'groupBy';
    const DISTINCT = 'distinct';

    const CATEGORY_TYPE = 'type';
    const CATEGORY_LOGIC = 'logic';
    const CATEGORY_VALUE = 'value';
    const CATEGORY_OPERATOR = 'operator';

    const COND = 'cond';
    const DATE = 'date';
    const TEXT = 'text';
    const NUMBER = 'number';
    const PERCENT = 'percent';
    const BOOLEAN = 'boolean';
    const GROUP_COND = 'groupCond';
    const CHART_NAME = 'chartName';
    const CHART_SELECT = 'chartSelect';

    const IN = '$in';                       // ∈
    const NOT_IN = '$not_in';               // ∉
    const GT = '$gt';                       // >
    const GTE = '$gte';                     // ≥
    const LT = '$lt';                       // <
    const LTE = '$lte';                     // ≤
    const EQUALS = '$equals';               // =
    const NOT_EQUALS = '$not_equals';       // ≠
    const SAME = '$same';                   // ===
    const NOT_SAME = '$not_same';           // !==
    const IS_NULL = '$is_null';             // IS NULL
    const NOT_NULL = '$not_null';           // IS NOT NULL
    const BETWEEN = '$between';             // BETWEEN
    const STARTS = '$starts';               // LIKE 'value%'
    const ENDS = '$ends';                   // LIKE '%value'
    const CONTAINS = '$contains';           // LIKE '%value%'
    const NOT_CONTAINS = '$not_contains';   // NOT LIKE '%value%'
    const _OR = '$or';                      // OR
    const _AND = '$and';                    // AND
    const SUM = '$sum';                     // SUM
    const MIN = '$min';                     // MIN
    const MAX = '$max';                     // MAX
    const COUNT = '$count';                 // COUNT

    const CURR_QUARTET = '$currentQuartet';
    const PREV_QUARTET = '$previousQuartet';
    const CURR_WEEK = '$currentWeek';
    const PREV_WEEK = '$previousWeek';
    const CURR_MONTH = '$currentMonth';
    const PREV_MONTH = '$previousMonth';
    const CURR_YEAR = '$currentYear';
    const PREV_YEAR = '$previousYear';
    const RELATIVE_DAYS = '$relativeDays';
}
