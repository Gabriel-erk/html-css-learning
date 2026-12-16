<?php

namespace Culturama\src\Domain\Repository;

use Culturama\Src\Domain\Model\User;

interface UserRepository
{
    // especificando que isso retorna um array de objetos da classe User, facilitando pro PHP entender o meu objetivo e corrigir caso algum valor DIFERENTE venha parar aqui, ele notificar-me
    /**
     * @return User[]
     */
    public function index(): array;

    public function findById(int $id): ?User;

    public function insert(User $user): bool;

    public function update(User $user): bool;

    public function delete(User $user): bool;
}