<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\حالاتController;
use App\Repository\حالاتRepository;
use App\Entity\حالة;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testحالات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->controller = new حالاتController($this->repository = $this->createMock(حالاتRepository::class));
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);
    }

    public function testGetAll(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new حالة());

        $response = $this->controller->getOne($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(حالة::class));

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'test']);

        $response = $this->controller->create($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(حالة::class));

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'test']);

        $response = $this->controller->update($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($this->isInstanceOf(حالة::class));

        $response = $this->controller->delete($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetAllNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn(null);

        $this->controller->getAll($this->request);
    }

    public function testGetOneNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getOne($this->request, 1);
    }
}


This test file covers the following scenarios:

1. `testGetAll()`: Tests the `getAll` method of the `حالاتController` class, which retrieves all `حالة` entities from the database.
2. `testGetOne()`: Tests the `getOne` method of the `حالاتController` class, which retrieves a single `حالة` entity from the database by its ID.
3. `testCreate()`: Tests the `create` method of the `حالاتController` class, which creates a new `حالة` entity in the database.
4. `testUpdate()`: Tests the `update` method of the `حالاتController` class, which updates an existing `حالة` entity in the database.
5. `testDelete()`: Tests the `delete` method of the `حالاتController` class, which deletes a `حالة` entity from the database.
6. `testGetAllNotFound()`: Tests the `getAll` method of the `حالاتController` class when no `حالة` entities are found in the database.
7. `testGetOneNotFound()`: Tests the `getOne` method of the `حالاتController` class when a `حالة` entity with the specified ID is not found in the database.

Each test method uses the `createMock` method to create mock objects for the `حالاتRepository` and `EntityManagerInterface` classes, and the `expects` method to specify the expected behavior of these mock objects. The `isInstanceOf` method is used to verify that the correct type of object is passed to the `persist` method of the `EntityManagerInterface` class.