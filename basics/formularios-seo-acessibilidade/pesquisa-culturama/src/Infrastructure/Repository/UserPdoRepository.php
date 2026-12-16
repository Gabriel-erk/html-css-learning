<?php

namespace Culturama\src\Infrastructure\Repository;

use Culturama\src\Domain\Model\User;
use Culturama\src\Domain\Repository\UserRepository;
use Exception;
use PDO;
use DateTimeIMmutable;
use PDOStatement;

class UserPdoRepository implements UserRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function index(): array
    {
        $sql = 'SELECT * FROM users';
        $stmt = $this->connection->query($sql);
        return $this->hydrateUsers($stmt);
    }

    /**
     * @throws Exception
     */
    private function hydrateUsers(PdoStatement $stmt): array
    {
        $usersData = $stmt->fetchAll();
        $users = [];
        foreach ($usersData as $userData) {
            $users[] = new User(
                $userData['id'],
                $userData['name'],
                $userData['age'],
                new DateTimeImmutable($userData['birth_date']),
                $userData['email'],
                $userData['phoneNumber'],
                $userData['imageUrl'],
                $userData['gender'],
                $userData['marital_status'],
                $userData['state'],
                $userData['city']
            );
        }
        return $users;
    }

    /**
     * @throws Exception
     */
    public function findById(int $id): ?User
    {
        $sql = 'SELECT * FROM users WHERE id = :id';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $userData = $stmt->fetch();
        if (!is_null($userData)) {
            return new User(
                $userData['id'],
                $userData['name'],
                $userData['age'],
                new DateTimeImmutable($userData['birth_date']),
                $userData['email'],
                $userData['phoneNumber'],
                $userData['imageUrl'],
                $userData['gender'],
                $userData['marital_status'],
                $userData['state'],
                $userData['city']
            );
        }
        return null;
    }

    public function insert(User $user): bool
    {
        // se is_null retornar false com o valor passado (valor da propriedade id do objeto user, obtido graças ao método getID) ele vai entrar no if (devido ao efeito de negação == '!'), logo, se is_null retornou false, a propriedade ID daquele objeto user NÃO é nullo, logo ele precisa ser atualizado, não inserido no banco novamente, pois ele já possui um id
        if (!is_null($user->getId())) {
            return $this->update($user);
        }

        if ($this->save($user)) {
            $user->setId($this->connection->lastInsertId());
            return true;
        }
        return false;
    }

    private function save(User $user): bool
    {
        $sql = 'INSERT INTO users(name, age, birth_date, email, phoneNumber, imageUrl, gender, marital_status, state, city) VALUES(:name, :age, :birth_date,:email, :phoneNumber, :imageUrl, :gender, :marital_status, :state, :city)';

        return $this->extracted($sql, $user);
    }

    public function update(User $user): bool
    {
        $sql = 'UPDATE users SET (name = :name, age = :age, birth_date = :birth_date, email = :email, phoneNumber = :phoneNumber, imageUrl = :imageUrl, gender = :gender, marital_status = :marital_status, state = :state, city = :city)';

        return $this->extracted($sql, $user);
    }

    public function delete(User $user): bool
    {
        if (is_null($user->getId())) {
            return false;
        }
        $sql = 'DELETE FROM users WHERE id = :id';
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $user->getId(), PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * @param string $sql
     * @param User $user
     * @return bool
     */
    private function extracted(string $sql, User $user): bool
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':name', $user->getName());
        $stmt->bindValue(':age', $user->getAge(), PDO::PARAM_INT);
        $stmt->bindValue(':birth_date', $user->getBirthDate()->format('Y-m-d'));
        $stmt->bindValue(':email', $user->getEmail());
        $stmt->bindValue(':phoneNumber', $user->getPhoneNumber());
        $stmt->bindValue(':imageUrl', $user->getImageUrl());
        $stmt->bindValue(':gender', $user->getGender());
        $stmt->bindValue(':marital_status', $user->getMaritalStatus());
        $stmt->bindValue(':state', $user->getState());
        $stmt->bindValue(':city', $user->getCity());

        return $stmt->execute();
    }
}