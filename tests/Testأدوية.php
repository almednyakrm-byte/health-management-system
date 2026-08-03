// File: Testأدوية.php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\أدويةController;
use App\Repository\أدويةRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testأدوية extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(أدويةRepository::class);
        $this->controller = new أدويةController($this->repository);
    }

    public function testGetAll(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedResponse);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById(): void
    {
        $id = 1;
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('getById')
            ->with($id)
            ->willReturn($expectedResponse);

        $response = $this->controller->getById($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate(): void
    {
        $data = ['name' => 'Test Medicine'];
        $expectedResponse = ['data' => $data];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO أدوية (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name']])
            ->willReturn(true);

        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $id = 1;
        $data = ['name' => 'Updated Medicine'];
        $expectedResponse = ['data' => $data];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE أدوية SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name'], 'id' => $id])
            ->willReturn(true);

        $response = $this->controller->update($id, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete(): void
    {
        $id = 1;
        $expectedResponse = ['message' => 'Medicine deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM أدوية WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id])
            ->willReturn(true);

        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response);
    }
}


Note: This test file assumes that the `أدويةController` class has methods for CRUD operations and that the `أدويةRepository` class has methods for interacting with the database. The `PDO` class is used to simulate database interactions. The `MockObject` class is used to create mock objects for the `PDO` and `أدويةRepository` classes.