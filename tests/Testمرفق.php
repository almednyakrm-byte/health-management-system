<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MarfqController;
use App\Repository\MarfqRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestMarfq extends TestCase
{
    private $controller;
    private $repository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MarfqRepository::class);
        $this->pdoMock = $this->createMock(\PDO::class);
        $this->controller = new MarfqController($this->repository);
    }

    public function testGetAll(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM marfq')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne(): void
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM marfq WHERE id = ?', [$id])
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn([]);
        $response = $this->controller->getOne($id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate(): void
    {
        $data = ['name' => 'marfq'];
        $expectedResponse = new JsonResponse(['data' => $data]);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO marfq (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($data);
        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $id = 1;
        $data = ['name' => 'marfq'];
        $expectedResponse = new JsonResponse(['data' => $data]);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE marfq SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($data);
        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->update($id, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete(): void
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM marfq WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn([]);
        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the CRUD operations for the 'مرفق' module. It uses mocked PDO statements to simulate database interactions. The tests cover the following scenarios:

- `testGetAll`: Tests the `getAll` method, which retrieves all records from the 'مرفق' table.
- `testGetOne`: Tests the `getOne` method, which retrieves a single record from the 'مرفق' table based on the provided ID.
- `testCreate`: Tests the `create` method, which inserts a new record into the 'مرفق' table.
- `testUpdate`: Tests the `update` method, which updates an existing record in the 'مرفق' table.
- `testDelete`: Tests the `delete` method, which deletes a record from the 'مرفق' table based on the provided ID.

Each test method uses the `createMock` method to create a mock object for the `PDO` class, which is used to simulate database interactions. The `expects` method is used to specify the expected behavior of the mock object, and the `willReturn` method is used to specify the expected return value of the mock object.