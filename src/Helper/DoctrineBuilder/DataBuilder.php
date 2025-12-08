<?php


namespace App\Helper\DoctrineBuilder;

use App\Entity\Entity;
use App\Helper\DatePeriod;
use App\API\Wizard\Condition;
use Doctrine\Common\Collections\Collection;

class DataBuilder
{
    public const ALLOWED_PERIOD = [
        Builder::CURR_QUARTET,
        Builder::PREV_QUARTET,
        Builder::CURR_WEEK,
        Builder::PREV_WEEK,
        Builder::CURR_MONTH,
        Builder::PREV_MONTH,
        Builder::CURR_YEAR,
        Builder::PREV_YEAR,
        Builder::RELATIVE_DAYS
    ];

    /**
     * @var array
     */
    private array $data = [];

    /**
     * @var Condition[]
     */
    private array $conditions;

    /**
     * @var Entity
     */
    private Entity $entity;

    /**
     * @var Entity[]
     */
    private array $joinEntities;

    /**
     * @var string
     */
    private string $chartValue;

    /**
     * @var string
     */
    private string $criteria = 'criteria';

    public function __construct(Entity $entity, array $joinEntities, array $conditions)
    {
        $this->entity = $entity;
        $this->conditions = $conditions;
        $this->joinEntities = $joinEntities;
    }

    /**
     * @param string $criteria
     * @return $this
     */
    public function setCriteria(string $criteria): self
    {
        $this->criteria = $criteria;
        return $this;
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        return $this->data;
    }

    public function build(): self
    {
        $this->data['alias'] = $this->criteria;

        foreach ($this->conditions as $condition) {
            switch ($condition->getType()) {
                case Builder::DISTINCT:
                    $this->buildDistinct();
                    break;

                case Builder::CHART_SELECT:
                case Builder::CHART_NAME:
                    $this->buildChart($condition);
                    break;

                case Builder::GROUP_BY:
                    $this->buildGroupBy($condition);
                    break;

                case Builder::GROUP_COND:
                    $this->buildWhere($condition, true);
                    break;

                default:
                    break;
            }
        }

        return $this;
    }

    private function buildDistinct(): void
    {
        $this->data['distinct'] = true;
    }

    /**
     * @param Condition $condition
     */
    private function buildChart(Condition $condition): void
    {
        $alias = $condition->getType();
        $value = $condition->getValue();
        $field = $this->normalizeField($condition->getField());

        if ($alias === Builder::CHART_SELECT) {
            $this->setChartValue($value);
            $operator = $condition->getOperator();
        } else {
            $operator = Builder::MAX;
        }

        $operator = strtoupper(ltrim($operator, '$'));

        $this->addSelect($field, $operator, $alias);
    }

    /**
     * @param Condition $condition
     */
    private function buildGroupBy(Condition $condition)
    {
        $field = $this->normalizeField($condition->getField());

        if (!in_array($field, $this->data['groupBy'] ?? [], true)) {
            $this->data['groupBy'][] = $field;
            $this->addSelect($field);
        }
    }

    /**
     * @param Condition $condition
     * @param bool $isRoot
     * @return array
     */
    private function buildWhere(Condition $condition, bool $isRoot = false): array
    {
        $type = $condition->getType();
        $value = $condition->getValue();
        $logic = $condition->getLogic();
        $operator = $condition->getOperator();

        $field = $this->normalizeField($condition->getField());

        if ($type === Builder::GROUP_COND) {
            $logicGroup = [];

            foreach ($condition->getConditions() as $child) {
                $logicGroup[] = $this->buildWhere($child);
            }

            if ($isRoot) {
                $this->data['where'][] = [$logic => $logicGroup];
            } else {
                return [$logic => $logicGroup];
            }
        }

        if ($type === Builder::COND) {
            return [
                $field => [
                    $operator => $this->normalizeValue($operator, $value)
                ]
            ];
        }

        return [];
    }

    /**
     * @param string|null $chartValue
     * @return $this
     */
    private function setChartValue(?string $chartValue): self
    {
        $this->chartValue = $chartValue === Builder::PERCENT
            ? Builder::PERCENT
            : Builder::NUMBER;

        return $this;
    }

    /**
     * @param string $field
     */
    private function addSelect(string $field, ?string $operator = null, ?string $alias = null)
    {
        $field = !str_contains($field, '.') ? "{$this->criteria}.{$field}" : $field;

        if($operator && $alias){
            $field = "{$operator}({$field}) as {$alias}";
        }

        if (!in_array($field, $this->data['select'] ?? [], true)) {
            $this->data['select'][] = $field;
        }
    }

    /**
     * @param string|null $fieldId
     * @param Collection|null $fields
     * @return string|null
     */
    private function normalizeField(?string $fieldId, ?Collection $fields = null): ?string
    {
        if (!$fieldId) return $fieldId;

        if (empty($fields)) {
            $fields = $this->entity->getFields();
        }

        foreach ($fields as $field) {

            if ($field->getId() === (int)$fieldId) {
                return "{$field->getFieldName()}";
            }

            if ($joinEntity = $this->joinEntities[$field->getTargetEntity()] ?? null) {

                $fieldName = $this->normalizeField($fieldId, $joinEntity->getFields());

                if (!$fieldName) continue;

                $this->registerJoin($field->getFieldName());

                return "{$field->getFieldName()}.{$fieldName}";
            }
        }

        return null;
    }

    /**
     * @param string $operator
     * @param $value
     * @return mixed|string|string[]
     */
    private function normalizeValue(string $operator, ?string $value = null)
    {
        if (in_array($operator, self::ALLOWED_PERIOD)) {

            if ($period = DatePeriod::$operator($value)) {

                $endDate = $period->endDate->format('Y-m-d H:i:s');
                $startDate = $period->startDate->format('Y-m-d H:i:s');

                return $this->normalizeValue(Builder::BETWEEN, "{$startDate} — {$endDate}");
            }

        }

        if ($operator === Builder::BETWEEN) {

            $parts = explode(' — ', $value);

            if (count($parts) === 2) {
                return array_map(
                    fn($v) => DatePeriod::isDate($v) ? "'{$v}'" : $v,
                    $parts
                );
            }
        }

        if (in_array($operator, [Builder::NOT_NULL, Builder::IS_NULL])) {
            return $operator;
        }

        return $value;
    }

    /**
     * @param string $joinKey
     * @param string $type
     * @return void
     */
    private function registerJoin(string $joinKey, string $type = 'inner'): void
    {
        $join = "{$this->criteria}.{$joinKey}";
        if (!isset($this->data['join'][$join])) {
            $this->data['join'][$join] = [
                'alias' => $joinKey,
                'type' => $type
            ];
        }
    }

    /**
     * @return ?bool
     */
    public function isPercentChartValue(): ?bool
    {
        return $this->chartValue === Builder::PERCENT;
    }

    /**
     * @param array $data
     * @return array
     */
    public function prepareChartData(array $data): array
    {
        $isPercent = $this->chartValue === Builder::PERCENT;

        $total = $isPercent ? array_sum(
            array_column($data, Builder::CHART_SELECT)
        ) : 0;

        foreach ($data as &$row) {

            if (empty($row[Builder::CHART_NAME])) {
                $row[Builder::CHART_NAME] = 'No Name';
            }

            if ($isPercent) {
                $row[Builder::CHART_SELECT] = $total != 0
                    ? round(($row[Builder::CHART_SELECT] / $total) * 100, 1)
                    : 0;
            }
        }

        unset($row);

        return $data;
    }
}
