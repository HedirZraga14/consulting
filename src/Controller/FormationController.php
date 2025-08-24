<?php

namespace App\Controller;

use App\Entity\Formation;
use App\Form\FormationType;
use App\Repository\FormationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FormationController extends AbstractController
{
    public function __construct(
        private readonly FormFactoryInterface $formFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly FormationRepository $formationRepository
    ) {}

    #[Route('/formations', name: 'app_formation')]
    public function index(): Response
    {
        $formations = $this->formationRepository->findAll();
        return $this->render('formation/index.html.twig', ['formations' => $formations]);
    }

    #[Route('/formationscreate', name: 'app_formationcreate')]
    public function create(Request $request): Response
    {
        $formation = new Formation();
        $form = $this->formFactory->create(FormationType::class, $formation);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($formation);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'La formation a été créée avec succès.');
            return $this->redirectToRoute('app_formation');
        }

        return $this->render('formation/create.html.twig', [
            'form' => $form->createView()
        ]);
    }

    

    #[Route('/formationsmodify/{id}', name: 'app_formationmodify')]
    public function modify(Request $request, Formation $formation): Response
    {
        $form = $this->formFactory->create(FormationType::class, $formation);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            
            $this->addFlash('success', 'La formation a été modifiée avec succès.');
            return $this->redirectToRoute('app_formation');
        }

        return $this->render('formation/modify.html.twig', [
            'form' => $form->createView(),
            'formation' => $formation,
        ]);
    }

    #[Route('/formationsdelete/{id}', name: 'app_formationdelete')]
    public function delete(Request $request, Formation $formation): Response
    {
        if ($this->isCsrfTokenValid('delete' . $formation->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($formation);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'La formation a été supprimée avec succès.');
        }

        return $this->redirectToRoute('app_formation');
    }

    #[Route('/formations/{id}', name: 'app_formationshow')]
    public function show(Formation $formation): Response
    {
        return $this->render('formation/show.html.twig', [
            'formation' => $formation,
        ]);
    }
}
