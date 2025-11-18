<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
class AddMemberToTeamInput
{
    #[Assert\NotBlank]
    public string $userId;

    #[Assert\NotNull]
    public array $roles;
}