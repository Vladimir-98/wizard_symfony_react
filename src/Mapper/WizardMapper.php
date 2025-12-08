<?php

namespace App\Mapper;

use App\Entity\Entity;
use App\Entity\Wizard;
use App\API\Wizard\Choice;
use App\Entity\EntityField;
use App\API\Wizard\Condition;
use App\Entity\WizardCondition;
use App\API\Wizard\SettingsType;
use App\API\Wizard\SettingsLogic;
use App\API\Wizard\SettingsValue;
use App\API\Wizard\SettingsField;
use App\API\Wizard\WizardSettings;
use App\API\Wizard\SettingsOperator;
use App\API\Wizard\BaseSettingsField;
use App\API\Wizard\Wizard as WizardDto;
use App\Helper\DoctrineBuilder\Builder;
use Doctrine\Common\Collections\Collection;

class WizardMapper
{
    /**
     * @param Wizard $wizard
     * @return WizardDto
     */
    public static function mapWizard(Wizard $wizard): WizardDto
    {
        $entity = $wizard->getEntity()
            ? $wizard->getEntity()->getId()
            : null;

        return (new WizardDto())
            ->setId($wizard->getId())
            ->setName($wizard->getName())
            ->setDescription($wizard->getDescription())
            ->setEntity($entity);
    }

    /**
     *
     * @return array
     * @var Entity[] $entities
     */
    public static function mapWizardChoices(array $entities): array
    {
        $choices = [];
        foreach ($entities as $entity) {
            $choices[] = (new Choice())
                ->setValue($entity->getId())
                ->setText($entity->getName());
        }

        return $choices;
    }

    /**
     * @param Collection $wizardConditions
     * @return array
     */
    public static function mapConditions(Collection $wizardConditions): array
    {
        $conditions = [];
        foreach ($wizardConditions as $cond) {
            $conditions[] = self::mapCondition($cond);
        }
        return $conditions;
    }

    /**
     * @param WizardCondition $cond
     * @return Condition
     */
    public static function mapCondition(WizardCondition $cond): Condition
    {
        $condition = new Condition();

        $id = $cond->getId();
        $value = $cond->getValue() ?? null;
        $type = $cond->getType() ? $cond->getType()->getValue() : null;
        $logic = $cond->getLogic() ? $cond->getLogic()->getValue() : null;
        $operator = $cond->getOperator() ? $cond->getOperator()->getValue() : null;
        $field = $cond->getEntityField() ? $cond->getEntityField()->getId() : null;

        $condition
            ->setId($id)
            ->setType($type)
            ->setField($field)
            ->setValue($value)
            ->setLogic($logic)
            ->setOperator($operator);

        foreach($cond->getChildren() as $child){
            $condition->addCondition(self::mapCondition($child));
        }

        return $condition;
    }

    /**
     * @param array $fields
     * @param Entity|null $entity
     * @param EntityField|null $parenField
     */
    public static function mapFields(array &$fields, ?Entity $entity, ?EntityField $parenField = null)
    {
        if (!$entity) return;

        foreach ($entity->getFieldsTargetEntity(false) as $field) {

            $id = $field->getId();
            $type = $field->getType();
            $label = $field->getLabelRu();

            if ($parenField) {
                $label = "{$parenField->getLabelRu()}({$label})";
            }

            $settingsField = new SettingsField();

            switch ($type){
                case 'datetime':
                case 'datetime_immutable':
                    $type = Builder::DATE;
                    break;
                case 'integer':
                case 'float':
                    $type = Builder::NUMBER;
                    break;
                case 'boolean':
                    $type = Builder::BOOLEAN;
                    break;
                default:
                    $type = Builder::TEXT;
                    break;
            }

            $settingsField
                ->setId($id)
                ->setType($type)
                ->setLabel($label);

            $fields[] = $settingsField;
        }
    }

    /**
     * @param array $data
     * @param WizardSettings $settings
     * @return WizardSettings
     */
    public static function mapSettings(array $data, WizardSettings $settings): WizardSettings
    {
        foreach ($data as $key => $value) {
            switch ($key) {
                case Builder::CATEGORY_OPERATOR:
                    $settings->setOperators(self::mapField($value, new SettingsOperator()));
                    break;
                case Builder::CATEGORY_TYPE:
                    $settings->setTypes(self::mapField($value, new SettingsType()));
                    break;
                case Builder::CATEGORY_VALUE:
                    $settings->setValues(self::mapField($value, new SettingsValue()));
                    break;
                case Builder::CATEGORY_LOGIC:
                    $settings->setLogics(self::mapField($value, new SettingsLogic()));
                    break;
                default:
                    break;
            }
        }

        return $settings;
    }

    /**
     * @param array $data
     * @param BaseSettingsField $prototype
     * @return array
     */
    public static function mapField(array $data, BaseSettingsField $prototype): array
    {
        $models = [];
        foreach ($data as $field) {

            $model = clone $prototype;

            $models[] = $model
                ->setId($field['id'])
                ->setType($field['type'])
                ->setValue($field['value'])
                ->setLabel($field['label']);
        }

        return $models;
    }

}
