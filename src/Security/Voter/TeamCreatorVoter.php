<?php

namespace App\Security\Voter;

use App\Entity\Membership;
use App\Entity\TeamCreator;
use App\Entity\User;
use App\Repository\MembershipRepository;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class TeamCreatorVoter extends Voter
{
    public const TEAM_VIEW = 'TEAM_VIEW';
    public const TEAM_EDIT = 'TEAM_EDIT';
    public const TEAM_MANAGE_MEMBERS = 'TEAM_MANAGE_MEMBERS';

    private const MANAGE_MEMBERS_PERMISSIONS = [
        'OWNER' => ['OWNER', 'MODERATOR', 'DEVELOPER', 'TESTER'],
        'MODERATOR' => ['DEVELOPER', 'TESTER'],
        'DEVELOPER' => [],
        'TESTER' => [],
    ];

    public function __construct(private readonly MembershipRepository $membershipRepository)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        if (!in_array($attribute, [self::TEAM_VIEW, self::TEAM_EDIT, self::TEAM_MANAGE_MEMBERS])) {
            return false;
        }
        // only on 'TeamCreator' Objects
        if (!$subject instanceof TeamCreator) {
            return false;
        }

        return true;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        // if the user is anonymous, do not grant access
        if (!$user instanceof User) {
            $vote?->addReason('The user is not logged in.');

            return false;
        }

        $teamCreator = $subject;

        $membership = $this->membershipRepository->findOneByUserAndTeam($user, $teamCreator);

        if (!$membership) {
            $vote?->addReason('The user has no membership to this team.');

            return false;
        }

        return match ($attribute) {
            self::TEAM_VIEW => $this->canView($membership),
            self::TEAM_EDIT => $this->canEdit($membership),
            self::TEAM_MANAGE_MEMBERS => $this->canManageMembers($membership),
            default => throw new \LogicException('This code should not be reached!'),
        };
    }

    private function canView(Membership $membership): bool
    {
        $roles = $membership->getRole();

        return !empty($roles);
    }

    public function canEdit(Membership $membership): bool
    {
        $roles = $membership->getRole();

        return in_array('OWNER', $roles) || in_array('MODERATOR', $roles) || in_array('DEVELOPER', $roles);
    }

    public function canManageMembers(Membership $membership): bool
    {
        $userRoles = $membership->getRole();
        foreach ($userRoles as $role) {
            if (!empty(self::MANAGE_MEMBERS_PERMISSIONS[$role] ?? [])) {
                return true;
            }
        }
        return false;
    }


    public function canManageTarget(Membership $userMembership, Membership $targetMembership): bool
    {
        $userRoles = $userMembership->getRole();
        $targetRoles = $targetMembership->getRole();

        foreach ($userRoles as $userRole) {
            $canManage = self::MANAGE_MEMBERS_PERMISSIONS[$userRole] ?? [];
            foreach ($targetRoles as $targetRole) {
                if (in_array($targetRole, $canManage, true)) {
                    return true;
                }
            }
        }

        return false;
    }
}
