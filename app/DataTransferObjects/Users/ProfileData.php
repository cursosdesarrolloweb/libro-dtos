<?php

namespace App\DataTransferObjects\Users;

final readonly class ProfileData
{
    public function __construct(
        public string $name,
        public string $email,
    ) {}
}
