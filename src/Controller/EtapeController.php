<?php

namespace App\Controller;

use App\Entity\Etape;
use App\Form\EtapeType;
use App\Repository\EtapeRepository;
use App\Entity\EtudeEtConseils;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EtapeController extends AbstractController
{
    public function __construct(
        private readonly FormFactoryInterface $formFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly EtapeRepository $etapeRepository
    ) {}

    #[Route('/etapes', name: 'app_etape', methods: ['GET'])]
    public function index(): Response
    {
        $etapes = $this->etapeRepository->createQueryBuilder('e')
            ->orderBy('e.num', 'ASC')
            ->getQuery()
            ->getResult();
        return $this->render('etape/index.html.twig', [
            'etapes' => $etapes,
            'canCreate' => false
        ]);
    }

    #[Route('/etapes/create/{etudeId}', name: 'app_etapecreate', methods: ['GET', 'POST'])]
    public function create(Request $request, int $etudeId): Response
    {
        try {
            // Find the etude by integer ID
            $etude = $this->entityManager->getRepository(EtudeEtConseils::class)->find($etudeId);
            
            if (!$etude) {
                throw $this->createNotFoundException('L\'étude spécifiée n\'existe pas.');
            }

            // Create the etape and set the relationship
            $etape = new Etape($etude);
            $form = $this->formFactory->create(EtapeType::class, $etape);

            $form->handleRequest($request);
            
            if ($form->isSubmitted() && $form->isValid()) {
                // Ensure we have a fresh etude entity
                $etude = $this->entityManager->getRepository(EtudeEtConseils::class)->find($etudeId);
                if (!$etude) {
                    throw $this->createNotFoundException('L\'étude spécifiée n\'existe pas.');
                }

                // Add the etape to the etude's collection
                $etude->addEtape($etape);

                // Persist the etude (which will cascade to the etape)
                $this->entityManager->persist($etude);
                $this->entityManager->flush();

                $this->addFlash('success', 'L\'étape a été créée avec succès.');
                return $this->redirectToRoute('app_etudeconseilsshow', ['id' => $etudeId]);
            }

            return $this->render('etape/create.html.twig', [
                'form' => $form->createView(),
                'etude' => $etude
            ]);

        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la création de l\'étape: ' . $e->getMessage());
            return $this->redirectToRoute('app_etudeconseilsshow', ['id' => $etudeId]);
        }
    }

    #[Route('/modifyetapes/{id}', name: 'app_etapemodify', methods: ['GET', 'POST'])]
    public function modify(Request $request, Etape $etape): Response
    {
        $form = $this->formFactory->create(EtapeType::class, $etape);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            
            $this->addFlash('success', 'L\'étape a été modifiée avec succès.');
            return $this->redirectToRoute('app_etape');
        }

        return $this->render('etape/modify.html.twig', [
            'form' => $form->createView(),
            'etape' => $etape,
        ]);
    }

    #[Route('/deleteetapes/{id}', name: 'app_etapedelete', methods: ['POST'])]
    public function delete(Request $request, Etape $etape): Response
    {
        $token = $request->request->get('_token');

        if ($this->isCsrfTokenValid('delete' . $etape->getId(), $token)) {
            $this->entityManager->remove($etape);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'L\'étape a été supprimée avec succès.');
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide.');
        }

        return $this->redirectToRoute('app_etape');
    }

    #[Route('/etapes/{id}', name: 'app_etapeshow', methods: ['GET'])]
    public function show(Etape $etape): Response
    {
        return $this->render('etape/show.html.twig', [
            'etape' => $etape,
        ]);
    }
}
