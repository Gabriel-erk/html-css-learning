<?php

namespace Culturama\Src\Infrastructure\Repository;

use Culturama\Src\Domain\Model\User;
use Culturama\Src\Domain\Repository\UserRepository;
use PDO;
use DateTimeIMmutable;
use PDOStatement;

class UserPdoRepository implements UserRepository
{
    private PDO $connection;
    public function __construct(PDO $connection) {
        $this->connection = $connection;
    }

    /**
     * @inheritDoc
     */
    public function index(): array
    {
        $sql = 'SELECT * FROM users';
        $stmt = $this->connection->query($sql);
        return [];
    }

//    private function hydrateUsers(PdoStatement $stmt): array
//    {
//        $usersData = $stmt->fetchAll();
//        $users = [];
//        foreach ($usersData as $userData) {
//            $users[] = new User(
//                $userData['id'],
//                $userData['name'],
//            );
//        }
//    }

    public function findById(User $user): ?User
    {
        // TODO: Implement findById() method.
    }

    public function insert(User $user): bool
    {
        // TODO: Implement insert() method.
    }

    public function update(User $user): bool
    {
        // TODO: Implement update() method.
    }

    public function delete(User $user): bool
    {
        // TODO: Implement delete() method.
    }
}