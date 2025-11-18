<?php

namespace App\Dto;

class RemoveMemberToTeamInput
{
    #[Assert\NotBlank]
    public string $userId;

    #[Assert\NotNull]
    public array $roles;
}