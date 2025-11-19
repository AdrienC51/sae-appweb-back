<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\TeamCreator;
use App\Form\TeamCreatorType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TeamController extends AbstractController
{
    #[Route('/team/creator/new', name: 'app_team_creator_new')]
    public function new(Request $request, EntityManagerInterface $em, UserRepository $userRepository): Response
    {
        $team = new TeamCreator();

        $form = $this->createForm(TeamCreatorType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $cropped = $request->request->get('avatar_cropped');
            if ($cropped) {
                $team->setAvatar($cropped);
            } else {
                $avatarFile = $form->get('avatar')->getData();
                if ($avatarFile instanceof UploadedFile) {
                    $mime = $avatarFile->getMimeType() ?? 'application/octet-stream';
                    $content = file_get_contents($avatarFile->getPathname());
                    $dataURL = sprintf('data:%s;base64,%s', $mime, base64_encode($content));
                    $team->setAvatar($dataURL);
                }
            }

            $team->setCreatedAt(new \DateTimeImmutable());

            $searchQuery = $form->get('searchUser')->get('query')->getData() ?? '';
            $usersFound = [];
            if ('' !== $searchQuery) {
                $usersFound = $userRepository->searchUsers($searchQuery);
            }

            $em->persist($team);
            $em->flush();

            return $this->redirectToRoute('/');
        }

        return $this->render('team/creator/new.html.twig', [
            'form' => $form->createView(),
            'usersFound' => $form->isSubmitted() ? ($usersFound ?? []) : [],
        ]);
    }
}

