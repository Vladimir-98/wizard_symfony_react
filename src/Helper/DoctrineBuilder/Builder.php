<?php

namespace App\Helper\DoctrineBuilder;

use Doctrine\ORM\Query\Expr;
use \Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;


class Builder implements BuilderInterface
{
    /**
     * @param EntityRepository $repo
     * @param Request $request
     *
     * @return QueryBuilder
     */
    public function buildFromQuery(EntityRepository $repo, Request $request): QueryBuilder
    {
        return $this->build($repo, [
            self::LIMIT => $request->get(self::LIMIT, 20),
            self::OFFSET => $request->get(self::OFFSET, 0),
            self::ORDER_BY => $request->get(self::ORDER_BY, null),
            self::GROUP_BY => $request->get(self::GROUP_BY, null),
            self::WHERE => $request->get(self::WHERE, null),
            self::PARAMS => $request->get(self::PARAMS, null),
            self::ALIAS => $request->get(self::ALIAS, null),
        ]);
    }

    /**
     * array $criteria, array $orderBy = null, $limit = null, $offset = null
     *
     * @param EntityRepository $repo
     * @param array $params
     *
     * @return QueryBuilder
     * @throws \Exception
     */
    public function build(EntityRepository $repo, array $params): QueryBuilder
    {
        $alias = isset($params[self::ALIAS]) ? $params[self::ALIAS] : 'rexx'.random_int(1, 200);

        $query = $repo->createQueryBuilder($alias);

        if (!empty($params[self::SELECT])) {
            $query->select($params[self::SELECT]);
        }

        if (!empty($params[self::DISTINCT])) {
            $query->distinct($params[self::DISTINCT]);
        }

        if (isset($params[self::JOIN])) {
            $this->addJoin($query, $alias, $params);
        }

        if (!empty($params[self::WHERE])) {
            $this->buildFilters($query, $alias, $params);
        }

        if (!empty($params[self::LIMIT]) && $params[self::LIMIT] != -1) {
            $query->setMaxResults($params[self::LIMIT]);
        }

        if (!empty($params[self::OFFSET])) {
            $query->setFirstResult($params[self::OFFSET]);
        }

        if (!empty($params[self::ORDER_BY])) {
            $this->buildOrderBy($query, $params[self::ORDER_BY], $alias);
        }

        if (!empty($params[self::GROUP_BY])) {
            $this->buildGroupBy($query, $params[self::GROUP_BY], $alias);
        }

        if (!empty($params[self::PARAMS])) {
            $this->setParams($query, $params);
        }

        return $query;
    }

    /**
     * @param QueryBuilder $query
     * @param string|array $groupBy
     * @param string $alias
     */
    private function buildGroupBy(QueryBuilder $query, $groupBy, string $alias)
    {
        if (!empty($groupBy)) {
            if (is_string($groupBy)) {
                if (false === strpos($groupBy, '.')) {
                    $groupBy = "$alias.$groupBy";
                }

                $query->addGroupBy($groupBy);
            } elseif (is_array($groupBy)) {
                foreach ($groupBy as $column) {
                    if (false === strpos($column, '.')) {
                        $column = "$alias.$column";
                    }

                    $query->addGroupBy($column);
                }
            }
        }
    }

    /**
     * @param QueryBuilder $query
     * @param string|array $orderBy
     * @param $alias
     */
    private function buildOrderBy(QueryBuilder $query, $orderBy, $alias)
    {
        if (!empty($orderBy)) {
            if (is_string($orderBy)) {
                if (false === strpos($orderBy, '.')) {
                    $orderBy = "$alias.$orderBy";
                }

                $query->orderBy($orderBy);
            } elseif (is_array($orderBy)) {
                foreach ($orderBy as $sort => $order) {
                    if (is_int($sort)) {
                        if (false === strpos($sort, '.')) {
                            $sort = "$alias.$sort";
                        }

                        $query->addOrderBy($sort);
                    } else {
                        if (false === strpos($sort, '.')) {
                            $sort = "$alias.$sort";
                        }

                        $query->addOrderBy($sort, $order);
                    }
                }
            }
        }
    }

    /**
     * @param QueryBuilder $query
     * @param Expr $expr
     * @param array $filters
     * @param string $alias
     *
     * @return array
     */
    private function addFilters(
        QueryBuilder $query,
        Expr $expr,
        array $filters,
        string $alias
    ): array
    {
        $predicts = [];

        foreach ($filters as $field => $filter) {

            if ($filter instanceof Expr\Base) {
                $predicts[] = $filter;
            } elseif (is_int($field)) {
                $predicts = array_merge(
                    $predicts,
                    $this->addFilters($query, $expr, $filter, $alias)
                );
            } elseif ($field === self::_OR) {
                $or = $this->addFilters($query, $expr, $filter, $alias);
                $predicts[] = call_user_func_array([$expr, 'orX'], $or);
            } elseif ($field === self::_AND) {
                $and = $this->addFilters($query, $expr, $filter, $alias);
                $predicts[] = call_user_func_array([$expr, 'andX'], $and);
            } else {
                if (!is_array($filter)) {
                    $value = $filter;
                    $filter = [];

                    if (in_array($value, [self::NOT_NULL, self::IS_NULL], true)) {
                        $filter[$value] = null;
                    } else {
                        $filter[self::EQUALS] = $value;
                    }
                }

                if (false === strpos($field, '.')) {
                    $field = "$alias.$field";
                }

                foreach ($filter as $op => $value) {
                    switch ($op) {
                        case self::EQUALS:
                            $value = $expr->literal($value);
                            $predicts[] = $expr->eq($field, $value);
                            break;
                        case self::SAME:
                            $predicts[] = $expr->eq($field, $value);
                            break;
                        case self::NOT_SAME:
                            $predicts[] = $expr->neq($field, $value);
                            break;
                        case self::NOT_EQUALS:
                            $value = $expr->literal($value);
                            $predicts[] = $expr->neq($field, $value);
                            break;
                        case self::STARTS:
                            $value = $expr->literal("$value%");
                            $predicts[] = $expr->like($field, $value);
                            break;
                        case self::ENDS:
                            $value = $expr->literal("%$value");
                            $predicts[] = $expr->like($field, $value);
                            break;
                        case self::CONTAINS:
                            $value = $expr->literal("%$value%");
                            $predicts[] = $expr->like($field, "$value");
                            break;
                        case self::NOT_CONTAINS:
                            $value = $expr->literal("%$value%");
                            $predicts[] = $expr->notLike($field, $value);
                            break;
                        case self::IN:
                            if (!is_array($value)) {
                                throw new BadRequestHttpException(self::IN.' requires an array');
                            }
                            $predicts[] = $expr->in($field, $value);
                            break;
                        case self::NOT_IN:
                            if (!is_array($value)) {
                                throw new BadRequestHttpException(self::NOT_IN.' requires an array');
                            }
                            $predicts[] = $expr->notIn($field, $value);
                            break;
                        case self::BETWEEN:
                        case self::CURR_QUARTET:
                        case self::PREV_QUARTET:
                        case self::CURR_WEEK:
                        case self::PREV_WEEK:
                        case self::CURR_MONTH:
                        case self::PREV_MONTH:
                        case self::CURR_YEAR:
                        case self::PREV_YEAR:
                        case self::RELATIVE_DAYS:
                            if (!is_array($value) || count($value) != 2) {
                                throw new BadRequestHttpException(self::BETWEEN.' requires an array with two values.');
                            }
                            $predicts[] = $expr->between($field, $value[0], $value[1]);
                            break;
                        case self::IS_NULL:
                            $predicts[] = $expr->isNull($field);
                            break;
                        case self::NOT_NULL:
                            $predicts[] = $expr->isNotNull($field);
                            break;
                        case self::LT:
                            $predicts[] = $expr->lt($field, $value);
                            break;
                        case self::LTE:
                            $predicts[] = $expr->lte($field, $value);
                            break;
                        case self::GT:
                            $predicts[] = $expr->gt($field, $value);
                            break;
                        case self::GTE:
                            $predicts[] = $expr->gte($field, $value);
                            break;
                        default:
                            throw new BadRequestHttpException("Did not recognize the operand: " . $op);
                    }
                }
            }
        }

        return $predicts;
    }

    /**
     * @param QueryBuilder $query
     * @param string $alias
     * @param array $params
     */
    private function buildFilters(QueryBuilder $query, string $alias, array $params)
    {
        if (is_array($params[self::WHERE])) {
            $expr = $query->expr();
            $and = $this->addFilters($query, $expr, $params[self::WHERE], $alias);
            call_user_func_array([$query, 'where'], $and);
        } else {
            throw new BadRequestHttpException();
        }
    }

    /**
     * @param QueryBuilder $query
     * @param array $params
     */
    private function setParams(QueryBuilder $query, array $params)
    {
        foreach ($params[self::PARAMS] as $key => $value) {
            $query->setParameter($key, $value);
        }
    }

    /**
     * @param QueryBuilder $query
     * @param string $alias
     * @param array $params
     */
    private function addJoin(QueryBuilder $query, string $alias, array $params)
    {
        foreach ($params[self::JOIN] as $join => $a) {
            if (false === strpos($join, '.')) {
                $join = "$alias.$join";
            }

            if (is_string($a)) {
                $a = [
                    'alias' => $a,
                ];
            }

            switch (strtolower(isset($a['type']) ? $a['type'] : 'inner')) {
                case 'inner':
                    $query->innerJoin(
                        $join,
                        $a['alias'],
                        isset($a['conditionType']) ? $a['conditionType'] : Join::WITH,
                        isset($a['condition']) ? $a['condition'] : null,
                        isset($a['indexBy']) ? $a['indexBy'] : null
                    );
                    break;
                case 'left':
                    $query->leftJoin(
                        $join,
                        $a['alias'],
                        isset($a['conditionType']) ? $a['conditionType'] : Join::WITH,
                        isset($a['condition']) ? $a['condition'] : null,
                        isset($a['indexBy']) ? $a['indexBy'] : null
                    );
                    break;
            }
        }
    }
}
