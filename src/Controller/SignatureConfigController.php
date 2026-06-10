<?php

namespace App\Controller;

use App\Entity\SignatureConfig;
use App\Form\SignatureConfigType;
use App\QueryGenerator\RuleConfigQueryGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/signature/config')]
final class SignatureConfigController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly RuleConfigQueryGenerator $configQueryGenerator,
    ) {
    }

    #[Route(name: 'app_signature_config_index', methods: ['GET'])]
    public function index(): Response
    {
        $signatureConfigRepository = $this->entityManager->getRepository(SignatureConfig::class);

        return $this->render('signature_config/index.html.twig', [
            'signature_configs' => $signatureConfigRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_signature_config_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $signatureConfig = new SignatureConfig();
        $form = $this->createForm(SignatureConfigType::class, $signatureConfig);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($signatureConfig);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_signature_config_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('signature_config/new.html.twig', [
            'signature_config' => $signatureConfig,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_signature_config_show', methods: ['GET'])]
    public function show(SignatureConfig $signatureConfig): Response
    {
        return $this->render('signature_config/show.html.twig', [
            'signature_config' => $signatureConfig,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_signature_config_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SignatureConfig $signatureConfig): Response
    {
        $form = $this->createForm(SignatureConfigType::class, $signatureConfig);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            return $this->redirectToRoute('app_signature_config_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('signature_config/edit.html.twig', [
            'signature_config' => $signatureConfig,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_signature_config_delete', methods: ['POST'])]
    public function delete(Request $request, SignatureConfig $signatureConfig): Response
    {
        if ($this->isCsrfTokenValid('delete'.$signatureConfig->getId(), $request->getPayload()->getString('_token'))) {
            $this->entityManager->remove($signatureConfig);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('app_signature_config_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/generate-query', name: 'app_signature_config_generate_query', methods: ['GET'])]
    public function generateQuery(SignatureConfig $signatureConfig): Response
    {
        $query = $this->configQueryGenerator->generate($signatureConfig);

        return $this->render('signature_config/generate_query.html.twig', [
            'query' => $query->getQuery(),
            'signature_config' => $signatureConfig,
        ]);
    }
}
