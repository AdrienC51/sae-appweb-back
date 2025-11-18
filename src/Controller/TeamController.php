<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\TeamCreator;
use App\Form\TeamCreatorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class TeamController extends AbstractController
{
    #[Route('/team', name: 'app_team')]
    public function index(): Response
    {
        return $this->render('team/index.html.twig', [
            'controller_name' => 'TeamController',
        ]);
    }

    #[Route('/team/creator/new', name: 'app_team_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $team = new TeamCreator();

        $form = $this->createForm(TeamCreatorType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                dump($form->getErrors(true, false));
                exit;
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($team);
            $em->flush();

            return $this->redirectToRoute('app_advertisement');
        }

        
    }
}
