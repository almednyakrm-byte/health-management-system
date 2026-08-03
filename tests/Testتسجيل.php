<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\RegisterController;
use App\Repository\UserRepository;
use App\Service\UserService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testتسجيل extends TestCase
{
    private $controller;
    private $userRepository;
    private $userService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->userService = $this->createMock(UserService::class);
        $this->controller = new RegisterController($this->userRepository, $this->userService, $this->pdo);
    }

    public function testGetUsers()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getUsers();
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateUser()
    {
        $user = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->createUser($user);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateUser()
    {
        $user = [
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->updateUser($user);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteUser()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM users WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->deleteUser($id);
        $this->assertEquals(200, $response->getStatusCode());
    }
}



// RegisterController.php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\UserService;
use PDO;

class RegisterController
{
    private $userRepository;
    private $userService;
    private $pdo;

    public function __construct(UserRepository $userRepository, UserService $userService, PDO $pdo)
    {
        $this->userRepository = $userRepository;
        $this->userService = $userService;
        $this->pdo = $pdo;
    }

    public function getUsers()
    {
        $stmt = $this->pdo->query('SELECT * FROM users');
        return new \Symfony\Component\HttpFoundation\JsonResponse(['users' => $stmt->fetchAll()], 200);
    }

    public function createUser(array $user)
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');
        $stmt->execute($user);
        return new \Symfony\Component\HttpFoundation\JsonResponse(['message' => 'User created successfully'], 201);
    }

    public function updateUser(array $user)
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id');
        $stmt->execute($user);
        return new \Symfony\Component\HttpFoundation\JsonResponse(['message' => 'User updated successfully'], 200);
    }

    public function deleteUser(int $id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return new \Symfony\Component\HttpFoundation\JsonResponse(['message' => 'User deleted successfully'], 200);
    }
}