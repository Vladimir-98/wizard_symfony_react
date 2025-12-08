<?php

namespace App\Controller;

use App\Helper\Lang;
use App\Entity\Wizard;
use App\API\Wizard\Chart;
use App\Service\WizardService;
use App\Entity\WizardCondition;
use App\API\Wizard\ConditionsRequest;
use App\Service\WizardConditionsService;
use App\API\Wizard\Wizard as WizardRequest;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


#[Route('/wizard', name: 'wizard_')]
final class WizardController extends AbstractController
{
    private WizardService $wizardService;
    private WizardConditionsService $wizardConditionsService;

    public function __construct(
        WizardService $wizardService,
        WizardConditionsService $wizardConditionsService
    )
    {
        $this->wizardService = $wizardService;
        $this->wizardConditionsService = $wizardConditionsService;
    }

    #[Route('', name: 'index')]
    public function index(): Response
    {
        return $this->render('wizard/index.html.twig', [
            'controller_name' => 'WizardController',
            'title' => 'List of wizards'
        ]);
    }

    #[Route('/get/{id}', name: 'get', defaults: ["id" => null], methods: ["POST"])]
    public function getWizard(?Wizard $wizard = null): JsonResponse
    {
        return $this->json($this->wizardService->getWizard($wizard));
    }

    #[Route('/create', name: 'create', methods: ["GET"])]
    #[Route('/edit/{id}', name: 'edit', methods: ["GET"])]
    public function editWizard(?int $id = null): Response
    {
        return $this->render('wizard/edit.html.twig', [
            'title' => Lang::trans('Report designer'),
            'id' => $id
        ]);
    }

    #[Route('/save', name: 'save', methods: ["POST"])]
    public function saveWizard(WizardRequest $wizardRequest): Response
    {
        return $this->json($this->wizardService->createWizard($wizardRequest));
    }

    #[Route('/update/{id}', name: 'update', methods: ["POST"])]
    public function updateWizard(?Wizard $wizard, WizardRequest $wizardRequest): Response
    {
        return $this->json($this->wizardService->updateWizard($wizard, $wizardRequest));
    }

    #[Route('/settings/{id}', name: 'settings', methods: ["POST"])]
    public function getSettings(?Wizard $wizard): Response
    {
        return $this->json($this->wizardService->getWizardSettings($wizard));
    }

    #[Route('/conditions/edit', name: 'conditions_edit', methods: ["POST"])]
    public function editOrCreateConditions(?ConditionsRequest $conditionsRequest): JsonResponse
    {
        $data = $this->wizardConditionsService->updateOrCreateConditions($conditionsRequest);
        return $this->json($data);
    }

    #[Route('/condition/delete/{id}', name: 'condition_delete', defaults: ["id" => null], methods: ["POST"])]
    public function deleteWizardCondition(?WizardCondition $wizardCondition): JsonResponse
    {
        $data = $this->wizardConditionsService->deleteWizardCondition($wizardCondition);
        return $this->json($data);
    }

    #[Route('/chart/get/{id}', name: 'chart', defaults: ["id" => null], methods: ["POST"])]
    public function getChartData(?Wizard $wizard): JsonResponse
    {
        $data = $this->wizardService->getChartData($wizard);
        return $this->json($data);
    }

    #[Route('/chart/edit', name: 'chart_edit', defaults: ["id" => null], methods: ["POST"])]
    public function setChartType(Chart $chart): JsonResponse
    {
        $data = $this->wizardService->setChartData($chart);
        return $this->json($data);
    }
}
