<?php

namespace App\Controller;

use App\Dto\AddMemberToTeamInput;
use App\Dto\RemoveMemberToTeamInput;
use App\Entity\Team;
use App\Entity\User;
use App\Entity\Membership;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class TeamMembershipController extends AbstractController
{
    #[Route('/teams/{teamId}/add-member', name: 'team_add_member', methods: ['POST'])]
    public function addMember(
        int $teamId,
        Request $request,
        EntityManagerInterface $em,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ): JsonResponse {
        $dto = $serializer->deserialize($request->getContent(), AddMemberToTeamInput::class, 'json');

        $errors = $validator->validate($dto);
        if (count($errors) > 0) {
            return new JsonResponse([
                'status' => 'error',
                'errors' => (string) $errors
            ], 422);
        }

        $team = $em->getRepository(Team::class)->find($teamId);
        if (!$team) throw new NotFoundHttpException('Team not found');

        $user = $em->getRepository(User::class)->find($dto->userId);
        if (!$user) throw new NotFoundHttpException('User not found');

        $membership = new Membership();
        $membership->setTeam($team);
        $membership->setMember($user);
        $membership->setRole($dto->roles);
        $membership->setJoinedAt(new \DateTimeImmutable());

        $em->persist($membership);
        $em->flush();

        return new JsonResponse([
            'status' => 'success',
            'membershipId' => $membership->getId()
        ], 201);
    }

    #[Route('/teams/{teamId}/remove-member', name: 'team_remove_member', methods: ['POST'])]
    public function removeMember(
        int $teamId,
        Request $request,
        EntityManagerInterface $em,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ): JsonResponse {
        $dto = $serializer->deserialize($request->getContent(), RemoveMemberToTeamInput::class, 'json'); # Cette étape permet de filtrer la requête HTTP en ne gardant que ce qui est mentionné dans le DTO

        $errors = $validator->validate($dto); #Cette étape vérifie les asserts mentionnés dans le Dto - Ex #[Assert\NotNull]
        if (count($errors) > 0) {
            return new JsonResponse([
                'status' => 'error',
                'errors' => (string) $errors
            ], 422);
        }

        $team = $em->getRepository(Team::class)->find($teamId);
        if (!$team) throw new NotFoundHttpException('Team not found');

        $membership = $em->getRepository(Membership::class)
            ->findOneBy(['team' => $team, 'member' => $dto->userId]);

        if (!$membership) {
            throw new NotFoundHttpException('Membership not found');
        }

        $em->remove($membership);
        $em->flush();

        return new JsonResponse(['status' => 'success'], 200);
    }
}
