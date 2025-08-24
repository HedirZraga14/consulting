<?php

namespace App\Controller;

use App\Entity\EtudeEtConseils;
use App\Entity\Etape;
use App\Form\EtudeEtConseilsType;
use App\Repository\EtudeEtConseilsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EtudeEtConseilsController extends AbstractController
{
    public function __construct(
        private readonly FormFactoryInterface $formFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly EtudeEtConseilsRepository $etudeEtConseilsRepository
    ) {}

    #[Route('/etudesconseils', name: 'app_etudeconseils')]
    public function index(): Response
    {
        $etudes = $this->etudeEtConseilsRepository->findAll();
        return $this->render('etude_et_conseils/index.html.twig', ['etudes' => $etudes]);
    }

    #[Route('/etudesconseilsmodify/{id}', name: 'app_etudeconseilsmodify', methods: ['GET', 'POST'])]
    public function modify(Request $request, EtudeEtConseils $etude): Response
    {
        try {
            $form = $this->formFactory->create(EtudeEtConseilsType::class, $etude);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $this->entityManager->persist($etude);
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'étude a été modifiée avec succès.');
                return $this->redirectToRoute('app_etudeconseils');
            }

            return $this->render('etude_et_conseils/modify.html.twig', [
                'form' => $form->createView(),
                'etude' => $etude
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la modification de l\'étude: ' . $e->getMessage());
            return $this->redirectToRoute('app_etudeconseils');
        }
    }

    #[Route('/etudesconseilsaddetape/{id}', name: 'app_etudeconseilsaddetape', methods: ['GET', 'POST'])]
    public function addEtape(Request $request, EtudeEtConseils $etude): Response
    {
        try {
            $etape = new Etape();
            $etape->setEtudeEtConseils($etude);
            
            $form = $this->createForm(EtapeType::class, $etape);
            $form->handleRequest($request);
            
            if ($form->isSubmitted() && $form->isValid()) {
                $etape->setNum(count($etude->getEtapes()) + 1);
                $etude->addEtape($etape);
                $this->entityManager->persist($etape);
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'étape a été ajoutée avec succès.');
                return $this->redirectToRoute('app_etudeconseilsmodify', ['id' => $etude->getId()]);
            }

            return $this->render('etude_et_conseils/add_etape.html.twig', [
                'form' => $form->createView(),
                'etude' => $etude
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de l\'ajout de l\'étape: ' . $e->getMessage());
            return $this->redirectToRoute('app_etudeconseilsmodify', ['id' => $etude->getId()]);
        }
    }

    #[Route('/etudesconseilsmodifyetape/{id}', name: 'app_etudeconseilsmodifyetape', methods: ['GET', 'POST'])]
    public function modifyEtape(Request $request, Etape $etape): Response
    {
        try {
            $form = $this->createForm(EtapeType::class, $etape);
            $form->handleRequest($request);
            
            if ($form->isSubmitted() && $form->isValid()) {
                $this->entityManager->persist($etape);
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'étape a été modifiée avec succès.');
                return $this->redirectToRoute('app_etudeconseilsmodify', ['id' => $etape->getEtudeEtConseils()->getId()]);
            }

            return $this->render('etude_et_conseils/add_etape.html.twig', [
                'form' => $form->createView(),
                'etude' => $etape->getEtudeEtConseils()
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la modification de l\'étape: ' . $e->getMessage());
            return $this->redirectToRoute('app_etudeconseilsmodify', ['id' => $etape->getEtudeEtConseils()->getId()]);
        }
    }

    #[Route('/etudesconseilsdeleteetape/{id}', name: 'app_etudeconseilsdeleteetape', methods: ['POST'])]
    public function deleteEtape(Request $request, Etape $etape): Response
    {
        try {
            if ($this->isCsrfTokenValid('delete_etape_' . $etape->getId(), $request->request->get('_token'))) {
                $etude = $etape->getEtudeEtConseils();
                $this->entityManager->remove($etape);
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'étape a été supprimée avec succès.');
            }
            return $this->redirectToRoute('app_etudeconseilsmodify', ['id' => $etude->getId()]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la suppression de l\'étape: ' . $e->getMessage());
            return $this->redirectToRoute('app_etudeconseilsmodify', ['id' => $etape->getEtudeEtConseils()->getId()]);
        }
    }

    #[Route('/etudesconseilscreate', name: 'app_etudeconseilscreate', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        try {
            $etude = new EtudeEtConseils();
            $form = $this->formFactory->create(EtudeEtConseilsType::class, $etude);

            $form->handleRequest($request);
            
            if ($form->isSubmitted() && $form->isValid()) {
                // Clear the entity manager to ensure a clean state
                $this->entityManager->clear();
                
                // Get fresh instances of the entities
                $etude = new EtudeEtConseils();
                $form = $this->formFactory->create(EtudeEtConseilsType::class, $etude);
                $form->handleRequest($request);
                
                // Get the étapes from the form
                $etapes = $form->get('etapes')->getData();
                
                // Set the étude and numbers for each étape
                foreach ($etapes as $i => $etape) {
                    // Ensure we have a new instance of Etape
                    $newEtape = new Etape();
                    $newEtape->setNum($i + 1);
                    $newEtape->setNom($etape->getNom());
                    $newEtape->setDescription($etape->getDescription());
                    $newEtape->setEtudeEtConseils($etude);
                    
                    // Add to the collection
                    $etude->addEtape($newEtape);
                }
                
                // Persist the étude with cascade persist
                $this->entityManager->persist($etude);
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'étude et conseil a été créée avec succès.');
                return $this->redirectToRoute('app_etudeconseils');
            }

            return $this->render('etude_et_conseils/create.html.twig', [
                'form' => $form->createView(),
                'errors' => $form->getErrors(true)
            ]);

        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la création de l\'étude: ' . $e->getMessage());
            return $this->redirectToRoute('app_etudeconseils');
        }
    }

    #[Route('/etudesconseilsdelete/{id}', name: 'app_etudeconseilsdelete', methods: ['POST'])]
    public function delete(Request $request, EtudeEtConseils $etude): Response
    {
        try {
            $token = $request->request->get('_token');
            
            if ($this->isCsrfTokenValid('delete' . $etude->getId(), $token)) {
                $this->entityManager->remove($etude);
                $this->entityManager->flush();
                $this->addFlash('success', 'L\'étude et conseil a été supprimée avec succès.');
            } else {
                $this->addFlash('error', 'Jeton CSRF invalide.');
            }

        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la suppression de l\'étude: ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_etudeconseils');
    }

    #[Route('/etudesconseils/{id}', name: 'app_etudeconseilsshow', methods: ['GET'])]
    public function show(EtudeEtConseils $etude): Response
    {
        try {
            return $this->render('etude_et_conseils/show.html.twig', [
                'etude' => $etude,
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Cette étude n\'existe pas.');
            return $this->redirectToRoute('app_etudeconseils');
        }
    }
}
