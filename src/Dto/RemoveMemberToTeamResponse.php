<?php

namespace App\Dto;

class RemoveMemberToTeamResponse
{
    #[Assert\NotBlank]
    public string $userId;

    #[Assert\NotNull]
    public array $roles;
}