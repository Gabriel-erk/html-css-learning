<?php

namespace Culturama\src\Presentation\Controller;

use Culturama\src\Domain\Model\User;
use Culturama\src\Presentation\Controller\Controller;

class UserController implements Controller
{

    public function index(): void
    {
        // TODO: Implement index() method.
    }

    /**
     * @param string $action
     * @param ?User $user
     * @return void
     */
    private function loadForm(string $action, ?User $user): void
    {

    }

    public function store(): void
    {
        // TODO: Implement store() method.
    }

    public function update(): void
    {
        // TODO: Implement update() method.
    }
}