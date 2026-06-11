<?php

namespace App\DocumentAutomation\Presentation\Controller;

use App\_Shared\Application\Command\CommandBusInterface;
use App\_Shared\Application\Query\QueryBusInterface;
use App\DocumentAutomation\Application\Command\CreateStaplingConfigCommand;
use App\DocumentAutomation\Application\Command\DeleteStaplingConfigCommand;
use App\DocumentAutomation\Application\Command\EditStaplingConfigCommand;
use App\DocumentAutomation\Application\Query\GetAllStaplingConfigsRuleQuery;
use App\DocumentAutomation\Application\Query\GetStaplingConfigurationDumpQuery;
use App\DocumentAutomation\Application\Query\GetStaplingConfigurationQuery;
use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Application\ViewModel\RuleViewModel;
use App\DocumentAutomation\Presentation\Form\StaplingConfigType;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\MetadataEnum;
use App\DocumentAutomation\Presentation\Input\StaplingConfigDTO;
use App\DocumentAutomation\Presentation\Input\StaplingRuleDTO;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/stapling/config')]
final class StaplingConfigController extends AbstractController
{
    public function __construct(
        private readonly CommandBusInterface $commandBus,
        private readonly QueryBusInterface $queryBus,
    ) {
    }

    #[Route(name: 'app_stapling_config_index', methods: ['GET'])]
    public function index(): Response
    {
        /** @var list<RuleConfigurationViewModel> $staplingConfigs */
        $staplingConfigs = $this->queryBus->execute(
            new GetAllStaplingConfigsRuleQuery()
        );

        return $this->render('stapling_config/index.html.twig', [
            'stapling_configs' => $staplingConfigs,
        ]);
    }

    #[Route('/new', name: 'app_stapling_config_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $staplingConfigDTO = new StaplingConfigDTO();
        $form = $this->createForm(StaplingConfigType::class, $staplingConfigDTO);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->commandBus->execute(new CreateStaplingConfigCommand(
                name: $staplingConfigDTO->name,
                slug: $staplingConfigDTO->slug,
                rules: array_map(
                    static fn (StaplingRuleDTO $rule) => new RuleViewModel(
                        glueOperator: $rule->glueOperator,
                        metadata: $rule->metadata->value,
                        comparisonOperator: $rule->comparisonOperator,
                        value: $rule->value
                    ),
                    $staplingConfigDTO->rules
                )
            ));

            return $this->redirectToRoute('app_stapling_config_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stapling_config/new.html.twig', [
            'stapling_config' => $staplingConfigDTO,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_stapling_config_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        $staplingConfig = $this->queryBus->execute(
            new GetStaplingConfigurationQuery($id)
        );

        return $this->render('stapling_config/show.html.twig', [
            'stapling_config' => $staplingConfig,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_stapling_config_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        /** @var RuleConfigurationViewModel $staplingConfigView */
        $staplingConfigView = $this->queryBus->execute(
            new GetStaplingConfigurationQuery($id)
        );

        $staplingConfig = new StaplingConfigDTO(
            slug: $staplingConfigView->slug,
            name: $staplingConfigView->name,
            rules: array_map(
                static fn ($rule) => new StaplingRuleDTO(
                    glueOperator: $rule->glueOperator,
                    metadata: MetadataEnum::from($rule->metadata),
                    comparisonOperator: $rule->comparisonOperator,
                    value: $rule->value,

                ),
                $staplingConfigView->rules
            )
        );

        $form = $this->createForm(StaplingConfigType::class, $staplingConfig);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->commandBus->execute(new EditStaplingConfigCommand(
                id: $id,
                name: $staplingConfig->name,
                slug: $staplingConfig->slug,
                rules: array_map(
                    static fn (StaplingRuleDTO $rule) => new RuleViewModel(
                        glueOperator: $rule->glueOperator,
                        metadata: $rule->metadata->value,
                        comparisonOperator: $rule->comparisonOperator,
                        value: $rule->value
                    ),
                    $staplingConfig->rules
                )
            ));

            return $this->redirectToRoute('app_stapling_config_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stapling_config/edit.html.twig', [
            'stapling_config' => $staplingConfig,
            'id' => $id,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_stapling_config_delete', methods: ['POST', 'DELETE'])]
    public function delete(Request $request, string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        if ($this->isCsrfTokenValid('delete'.$id, $request->getPayload()->getString('_token'))) {
            $this->commandBus->execute(new DeleteStaplingConfigCommand($id));
        }

        return $this->redirectToRoute('app_stapling_config_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/generate-query', name: 'app_stapling_config_generate_query', methods: ['GET'])]
    public function generateQuery(string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        $staplingConfig = $this->queryBus->execute(
            new GetStaplingConfigurationQuery($id)
        );

        $query = $this->queryBus->execute(new GetStaplingConfigurationDumpQuery($id));

        return $this->render('stapling_config/generate_query.html.twig', [
            'stapling_config' => $staplingConfig,
            'query' => $query,
        ]);
    }
}
