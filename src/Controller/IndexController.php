<?php

namespace App\Controller;

use App\Repository\FormationRepository;
use App\Repository\EtudeEtConseilsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class IndexController extends AbstractController
{
    #[Route('/home', name: 'app_homepage')]
    public function index(
        FormationRepository $formationRepository,
        EtudeEtConseilsRepository $etudeEtConseilsRepository,
        EntityManagerInterface $entityManager
    ): Response {
        // Get statistics
        $formationsTotal = $formationRepository->count([]);
        
        // Get études en cours (those that have étapes)
        $etudes = $etudeEtConseilsRepository->findAll();
        $etudesEnCours = 0;
        foreach ($etudes as $etude) {
            if ($etude->getEtapes()->count() > 0) {
                $etudesEnCours++;
            }
        }

        // Get averages
        $totalEtapes = 0;
        foreach ($etudes as $etude) {
            $totalEtapes += $etude->getNombreEtapes();
        }
        $moyenneEtapes = count($etudes) > 0 ? round($totalEtapes / count($etudes), 1) : 0;

        // Get recent items
        $formationsRecents = $formationRepository->findBy([], [], 5);
        $etudesRecents = $etudeEtConseilsRepository->findBy([], [], 5);

        // Get alerts
        

        return $this->render('index.html.twig', [
            'formationsTotal' => $formationsTotal,
            'etudesEnCours' => $etudesEnCours,
            'moyenneEtapes' => $moyenneEtapes,
            'formationsRecents' => $formationsRecents,
            'etudesRecents' => $etudesRecents,
        
           
        ]);
    }
}
