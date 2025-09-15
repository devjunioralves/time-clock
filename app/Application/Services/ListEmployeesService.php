<?php

use App\Domain\Repositories\UserRepositoryInterface;

class ListEmployeesService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function execute()
    {
        return $this->userRepository->getAll();
    }
}
