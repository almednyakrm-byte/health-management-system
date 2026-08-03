<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\مرضىController;
use App\Repository\مرضىRepository;
use App\Entity\مرضى;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginatorInterface;

class Testمرضى extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(مرضىRepository::class);
        $this->controller = new مرضىController($this->repository);
    }

    public function testGetAll()
    {
        $expectedData = [new مرضى()];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedData);

        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, $response->getContent());
    }

    public function testGetById()
    {
        $expectedData = new مرضى();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $response = $this->controller->getById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, $response->getContent());
    }

    public function testGetByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getById(1);
    }

    public function testCreate()
    {
        $data = ['name' => 'مرضى'];
        $expectedData = new مرضى();
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedData);

        $response = $this->controller->create($data);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedData, $response->getContent());
    }

    public function testUpdate()
    {
        $data = ['name' => 'مرضى'];
        $expectedData = new مرضى();
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, $data)
            ->willReturn($expectedData);

        $response = $this->controller->update(1, $data);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, $response->getContent());
    }

    public function testUpdateNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $data = ['name' => 'مرضى'];
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, $data)
            ->willReturn(null);

        $this->controller->update(1, $data);
    }

    public function testDelete()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn(null);

        $this->controller->delete(1);
    }
}