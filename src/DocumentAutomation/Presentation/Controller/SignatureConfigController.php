<?php

namespace App\DocumentAutomation\Presentation\Controller;

use App\_Shared\Application\Command\CommandBusInterface;
use App\_Shared\Application\Query\QueryBusInterface;
use App\DocumentAutomation\Application\Command\CreateSignatureConfigCommand;
use App\DocumentAutomation\Application\Command\DeleteSignatureConfigCommand;
use App\DocumentAutomation\Application\Command\EditSignatureConfigCommand;
use App\DocumentAutomation\Application\Query\GetAllSignatureConfigsRuleQuery;
use App\DocumentAutomation\Application\Query\GetSignatureConfigurationDumpQuery;
use App\DocumentAutomation\Application\Query\GetSignatureConfigurationQuery;
use App\DocumentAutomation\Application\ViewModel\RuleConfigurationViewModel;
use App\DocumentAutomation\Application\ViewModel\RuleViewModel;
use App\DocumentAutomation\Presentation\Form\SignatureConfigType;
use App\DocumentAutomation\Infrastructure\Persistence\Schemat\MetadataEnum;
use App\DocumentAutomation\Presentation\Input\SignatureConfigDTO;
use App\DocumentAutomation\Presentation\Input\SignatureRuleDTO;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/signature/config')]
final class SignatureConfigController extends AbstractController
{
    public function __construct(
        private readonly CommandBusInterface $commandBus,
        private readonly QueryBusInterface $queryBus,
    ) {
    }

    #[Route(name: 'app_signature_config_index', methods: ['GET'])]
    public function index(): Response
    {
        /** @var list<RuleConfigurationViewModel> $signatureConfigs */
        $signatureConfigs = $this->queryBus->execute(
            new GetAllSignatureConfigsRuleQuery()
        );

        return $this->render('signature_config/index.html.twig', [
            'signature_configs' => $signatureConfigs,
        ]);
    }

    #[Route('/new', name: 'app_signature_config_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $signatureConfigDTO = new SignatureConfigDTO();
        $form = $this->createForm(SignatureConfigType::class, $signatureConfigDTO);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->commandBus->execute(new CreateSignatureConfigCommand(
                name: $signatureConfigDTO->name,
                slug: $signatureConfigDTO->slug,
                rules: array_map(
                    static fn (SignatureRuleDTO $rule) => new RuleViewModel(
                        glueOperator: $rule->glueOperator,
                        metadata: $rule->metadata->value,
                        comparisonOperator: $rule->comparisonOperator,
                        value: $rule->value
                    ),
                    $signatureConfigDTO->rules
                ),
            ));

            return $this->redirectToRoute('app_signature_config_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('signature_config/new.html.twig', [
            'signature_config' => $signatureConfigDTO,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_signature_config_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        $signatureConfig = $this->queryBus->execute(
            new GetSignatureConfigurationQuery($id)
        );

        return $this->render('signature_config/show.html.twig', [
            'signature_config' => $signatureConfig,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_signature_config_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        /** @var RuleConfigurationViewModel $signatureConfigView */
        $signatureConfigView = $this->queryBus->execute(
            new GetSignatureConfigurationQuery($id)
        );

        $signatureConfig = new SignatureConfigDTO(
            slug: $signatureConfigView->slug,
            name: $signatureConfigView->name,
            rules: array_map(
                static fn (RuleViewModel $rule) => new SignatureRuleDTO(
                    glueOperator: $rule->glueOperator,
                    metadata: MetadataEnum::from($rule->metadata),
                    comparisonOperator: $rule->comparisonOperator,
                    value: $rule->value,
                    optional: $rule->optional,
                    id: $rule->id,
                ),
                $signatureConfigView->rules
            )
        );

        $form = $this->createForm(SignatureConfigType::class, $signatureConfig);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->commandBus->execute(new EditSignatureConfigCommand(
                id: $id,
                name: $signatureConfig->name,
                slug: $signatureConfig->slug,
                rules: array_map(
                    static fn (SignatureRuleDTO $rule) => new RuleViewModel(
                        glueOperator: $rule->glueOperator,
                        metadata: $rule->metadata->value,
                        comparisonOperator: $rule->comparisonOperator,
                        value: $rule->value,
                        id: $rule->id
                    ),
                    $signatureConfig->rules
                )
            ));

            return $this->redirectToRoute('app_signature_config_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('signature_config/edit.html.twig', [
            'signature_config' => $signatureConfig,
            'id' => $id,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_signature_config_delete', methods: ['POST', 'DELETE'])]
    public function delete(Request $request, string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        if ($this->isCsrfTokenValid('delete'.$id, $request->getPayload()->getString('_token'))) {
            $this->commandBus->execute(new DeleteSignatureConfigCommand($id));
        }

        return $this->redirectToRoute('app_signature_config_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/generate-query', name: 'app_signature_config_generate_query', methods: ['GET'])]
    public function generateQuery(string $id): Response
    {
        if (!is_numeric($id)) {
            throw $this->createNotFoundException('Invalid ID');
        }

        $signatureConfig = $this->queryBus->execute(
            new GetSignatureConfigurationQuery($id)
        );

        $query = $this->queryBus->execute(new GetSignatureConfigurationDumpQuery($id));

        return $this->render('signature_config/generate_query.html.twig', [
            'signature_config' => $signatureConfig,
            'query' => $query,
        ]);
    }
}
