<?php

namespace App\Service;

use App\Entity\Entity;
use App\Entity\Wizard;
use App\API\Wizard\Chart;
use App\Mapper\WizardMapper;
use App\API\Wizard\Condition;
use App\Helper\FilePutHelper;
use App\API\Wizard\IdResponse;
use App\API\Wizard\ChartResponse;
use App\API\Wizard\WizardSettings;
use App\API\Wizard\WizardResponse;
use App\Entity\EntityFieldSetting;
use App\Repository\EntityRepository;
use App\Repository\WizardRepository;
use App\API\Wizard\ConditionsRequest;
use App\Helper\DoctrineBuilder\Builder;
use App\Exception\ApiNotFoundException;
use Doctrine\ORM\EntityManagerInterface;
use App\API\Wizard\WizardSettingsResponse;
use App\Exception\ApiServerErrorException;
use App\Helper\DoctrineBuilder\DataBuilder;
use Doctrine\Common\Collections\Collection;
use App\API\Wizard\Wizard as WizardRequest;
use App\Helper\EntityCloner\EntityFieldsTrait;
use App\Repository\EntityFieldSettingRepository;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class WizardService
{
    use EntityFieldsTrait, FilePutHelper;

    private EntityManagerInterface $em;
    private ValidatorInterface $validator;
    private UrlGeneratorInterface $generateUrl;

    public function __construct(
        EntityManagerInterface $em,
        ValidatorInterface $validator,
        UrlGeneratorInterface $generateUrl
    )
    {
        $this->em = $em;
        $this->validator = $validator;
        $this->generateUrl = $generateUrl;
    }

    /**
     * @param Wizard|null $wizard
     * @return WizardResponse
     */
    public function getWizard(?Wizard $wizard): WizardResponse
    {
        /** @var EntityRepository $entityRep */
        $entityRep = $this->em->getRepository(Entity::class);

        if (!$wizard) $wizard = new Wizard();

        return new WizardResponse(
            WizardMapper::mapWizard($wizard),
            WizardMapper::mapWizardChoices($entityRep->findAllForWizard())
        );
    }

    /**
     * @param WizardRequest $wizardRequest
     * @return IdResponse
     */
    public function createWizard(WizardRequest $wizardRequest): IdResponse
    {
        $wizard = new Wizard();

        $this->upsertWizard($wizard, $wizardRequest);

        return new IdResponse($wizard->getId());
    }

    /**
     * @param Wizard|null $wizard
     * @param WizardRequest $wizardRequest
     * @return IdResponse
     */
    public function updateWizard(?Wizard $wizard, WizardRequest $wizardRequest): IdResponse
    {
        if (!$wizard) {
            throw new ApiNotFoundException('Wizard Not Found!');
        }

        $this->upsertWizard($wizard, $wizardRequest);

        return new IdResponse($wizard->getId());
    }

    /**
     * @param Wizard $wizard
     * @param WizardRequest $wizardRequest
     */
    private function upsertWizard(Wizard $wizard, WizardRequest $wizardRequest): void
    {
        /** @var EntityRepository $entityRep */
        $entityRep = $this->em->getRepository(Entity::class);

        try {
            $entity = $entityRep->find($wizardRequest->getEntity());

            // Save Entity Fields
            if ($entity && $entity->getFields()->isEmpty()) {
                $this->saveEntityFields($entity);
                $this->saveRelatedEntityFields($entity->getFieldsTargetEntity());
            }

            $wizard
                ->setName($wizardRequest->getName())
                ->setDescription($wizardRequest->getDescription())
                ->setEntity($entity);

            $this->em->persist($wizard);
            $this->em->flush();

        } catch (\Throwable $throwable) {
            throw new ApiServerErrorException($throwable);
        }
    }

    /**
     * @param Wizard|null $wizard
     * @return WizardSettingsResponse
     */
    public function getWizardSettings(?Wizard $wizard): WizardSettingsResponse
    {
        if (!$wizard) {
            throw new ApiNotFoundException('Wizard Not Found!');
        }

        $wizardConditions = $wizard->getWizardConditionsParent(false);

        return new WizardSettingsResponse(
            $this->getSettings($wizard),
            $this->getWizardConditions($wizardConditions)
        );
    }

    /**
     * @param Wizard $wizard
     * @return WizardSettings
     */
    private function getSettings(Wizard $wizard): WizardSettings
    {
        if (!$entity = $wizard->getEntity()) {
            throw new ApiNotFoundException('Entity Not Found!');
        }

        try {
            /** @var EntityRepository $entityRep */
            $entityRep = $this->em->getRepository(Entity::class);

            /** @var EntityFieldSettingRepository $entityFieldSettingsRep */
            $entityFieldSettingsRep = $this->em->getRepository(EntityFieldSetting::class);

            $fields = [];
            WizardMapper::mapFields($fields, $entity);

            $entities = $entityRep->findAllByNamespaces($entity->getFieldsTargetEntityNamespaces());

            foreach ($entity->getFieldsTargetEntity() as $parenField) {
                WizardMapper::mapFields($fields, $entities[$parenField->getTargetEntity()], $parenField);
            }

            $wizardSettings = new WizardSettings();

            $wizardSettings->setFields($fields);

            $wizardSettings = WizardMapper::mapSettings(
                $entityFieldSettingsRep->findAllGroupCategories(),
                $wizardSettings
            );

            return $wizardSettings;

        } catch (\Throwable $throwable) {
            throw new ApiServerErrorException($throwable);
        }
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
     * @param Chart $chart
     * @return IdResponse
     */
    public function setChartData(Chart $chart): IdResponse
    {
        /** @var WizardRepository $wizardFieldRep */
        $wizardRep = $this->em->getRepository(Wizard::class);

        /** @var Wizard $wizard */
        $wizard = $wizardRep->find($chart->getWizard());

        if (!$wizard) {
            throw new ApiNotFoundException('Wizard Not Found!');
        }

        $wizard->setChart($chart->getType());

        $this->em->persist($wizard);
        $this->em->flush();

        return new IdResponse($wizard->getId());
    }

    /**
     * @param Wizard|null $wizard
     * @return ChartResponse
     */
    public function getChartData(?Wizard $wizard): ChartResponse
    {
        if (!$wizard) {
            throw new ApiNotFoundException('Wizard Not Found!');
        }

        return new ChartResponse($this->getChartBuilder($wizard));
    }

    /**
     * Chart Builder
     *
     * @param Wizard|null $wizard
     * @return Chart
     */
    public function getChartBuilder(?Wizard $wizard): Chart
    {
        /** @var EntityRepository $entityRep */
        $entityRep = $this->em->getRepository(Entity::class);

        /** @var EntityRepository $repo */
        $repo = $this->em->getRepository($wizard->getEntity()->getNamespace());

        try {

            $chart = new Chart();

            $wizardConditions = $wizard->getWizardConditionsParent(false);
            $conditions = WizardMapper::mapConditions($wizardConditions);

            $data = new ConditionsRequest();
            $data->setWizard($wizard->getId())->setConditions($conditions);

            $errors = $this->validator->validate($data);
            if (count($errors) > 0) return $chart;

            $rootEntity = $wizard->getEntity();
            $joinEntities = $entityRep->findAllByNamespaces($rootEntity->getFieldsTargetEntityNamespaces());

            $builder = new Builder();
            $dataBuilder = new DataBuilder($rootEntity, $joinEntities, $conditions);

            $data = $builder
                ->build($repo, $dataBuilder->build()->getData())
                ->getQuery()
                ->getResult();

            return $chart
                ->setWizard($wizard->getId())
                ->setTitle($wizard->getName())
                ->setType($wizard->getChart())
                ->setData($dataBuilder->prepareChartData($data))
                ->setIsPercent($dataBuilder->isPercentChartValue());

        } catch (\Throwable $throwable) {
            throw new ApiServerErrorException($throwable);
        }
    }
}
