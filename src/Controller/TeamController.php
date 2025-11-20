<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Membership;
use App\Entity\TeamCreator;
use App\Form\TeamCreatorType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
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

        $users = $userRepository->findAllOrderedByNickname();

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

            $selectedUserIds = $request->request->all('members');
            foreach ($selectedUserIds as $userId) {
                $user = $userRepository->find($userId);
                if ($user) {
                    $membership = new Membership();
                    $membership->setTeam($team);
                    $membership->setMember($user);
                    $membership->setJoinedAt(new \DateTimeImmutable());
                    $em->persist($membership);
                }
            }

            $em->persist($team);
            $em->flush();

            return $this->redirectToRoute('app_user_all');
        }

        return $this->render('team/creator/new.html.twig', [
            'form' => $form->createView(),
            'users' => $users,
        ]);
    }

    #[Route('/team/users/search', name: 'app_team_user_search')]
    public function searchUsers(Request $request, UserRepository $userRepository): JsonResponse
    {
        $q = $request->query->get('q', '');
        $users = $q ? $userRepository->searchByNickname($q) : $userRepository->findAllOrderedByNickname();

        $data = array_map(fn ($u) => ['id' => $u->getId(), 'nickname' => $u->getNickname()], $users);

        return $this->json($data);
    }
}
