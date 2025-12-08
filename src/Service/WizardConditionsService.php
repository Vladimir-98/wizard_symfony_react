<?php

namespace App\Service;

use App\Entity\Wizard;
use App\Entity\EntityField;
use App\Mapper\WizardMapper;
use App\API\Wizard\Condition;
use App\API\Wizard\IdResponse;
use App\Entity\WizardCondition;
use App\Entity\EntityFieldSetting;
use App\Repository\WizardRepository;
use App\API\Wizard\ConditionsRequest;
use App\API\Wizard\ConditionsResponse;
use App\Exception\ApiNotFoundException;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\EntityFieldRepository;
use App\Exception\ApiServerErrorException;
use Doctrine\Common\Collections\Collection;
use App\Repository\WizardConditionRepository;
use App\Repository\EntityFieldSettingRepository;

class WizardConditionsService
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * @param ConditionsRequest $conditionsRequest
     * @return ConditionsResponse
     */
    public function updateOrCreateConditions(ConditionsRequest $conditionsRequest): ConditionsResponse
    {
        /** @var WizardRepository $wizardFieldRep */
        $wizardRep = $this->em->getRepository(Wizard::class);

        /** @var Wizard $wizard */
        $wizard = $wizardRep->find($conditionsRequest->getWizard());

        if(!$wizard){
            throw new ApiNotFoundException('Wizard Not Found!');
        }

        try {
            foreach ($conditionsRequest->getConditions() as $condition) {
                $this->upsertWizardCondition($condition, $wizard);
            }
        } catch (\Throwable $throwable) {
            throw new ApiServerErrorException($throwable);
        }

        $conditions = $this->getWizardConditions($wizard->getWizardConditionsParent(false));

        return new ConditionsResponse($conditions, !empty($conditions));
    }

    /**
     * @param Condition $condition
     * @param Wizard $wizard
     * @param WizardCondition|null $parent
     */
    private function upsertWizardCondition(
        Condition $condition,
        Wizard $wizard,
        ?WizardCondition $parent = null
    )
    {
        /** @var EntityFieldRepository $entityFieldRep */
        $entityFieldRep = $this->em->getRepository(EntityField::class);

        /** @var WizardConditionRepository $wizardConditionRep */
        $wizardConditionRep = $this->em->getRepository(WizardCondition::class);

        /** @var EntityFieldSettingRepository $entityFieldSettingsRep */
        $entityFieldSettingsRep = $this->em->getRepository(EntityFieldSetting::class);

        $id = $condition->getId();
        $type = $condition->getType();
        $field = $condition->getField();
        $value = $condition->getValue();
        $logic = $condition->getLogic();
        $operator = $condition->getOperator();

        if($field) {
            $field = $entityFieldRep->find($field);
        }
        if ($type) {
            $type = $entityFieldSettingsRep->findOneBy(['value' => $type]);
        }
        if($logic) {
            $logic = $entityFieldSettingsRep->findOneBy(['value' => $logic]);
        }
        if ($operator) {
            $operator = $entityFieldSettingsRep->findOneBy(['value' => $operator]);
        }

        $wizardCondition = $id ? $wizardConditionRep->find($id) : new WizardCondition();

        $wizardCondition
            ->setType($type)
            ->setValue($value)
            ->setLogic($logic)
            ->setWizard($wizard)
            ->setParent($parent)
            ->setOperator($operator)
            ->setEntityField($field);

        if($parent){
            $parent->addChild($wizardCondition);
        }

        $this->em->persist($wizardCondition);

        foreach ($condition->getConditions() as $child) {
            $this->upsertWizardCondition($child, $wizard, $wizardCondition);
        }

        $this->em->flush();
    }

    /**
     * @param Collection $wizardConditions
     * @return Condition[]
     */
    private function getWizardConditions(Collection $wizardConditions): array
    {
        try {
            return WizardMapper::mapConditions($wizardConditions);
        } catch (\Throwable $throwable) {
            throw new ApiServerErrorException($throwable);
        }
    }

    /**
     * @param WizardCondition|null $wizardCondition
     * @return IdResponse
     */
    public function deleteWizardCondition(?WizardCondition $wizardCondition): IdResponse
    {
        if (!$wizardCondition) {
            throw new ApiNotFoundException('WizardCondition Not Found!');
        }

        $id = $wizardCondition->getId();

        $this->em->remove($wizardCondition);
        $this->em->flush();

        return new IdResponse($id);
    }
}
