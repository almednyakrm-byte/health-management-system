<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\TimingsController;
use App\Repository\TimingsRepository;
use App\Entity\Timing;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginatorInterface;

class TestTimings extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(TimingsRepository::class);
        $this->controller = new TimingsController($this->repository);

        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('query')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('exec')->willReturn(1);
        $this->pdo->method('commit')->willReturn(1);
        $this->pdo->method('rollBack')->willReturn(1);
    }

    public function testGetTimings()
    {
        $this->repository->method('findAll')->willReturn([
            new Timing(1, '2022-01-01', '10:00', '12:00'),
            new Timing(2, '2022-01-02', '13:00', '15:00'),
        ]);

        $request = new Request();
        $request->attributes->set('page', 1);
        $request->attributes->set('limit', 10);

        $response = $this->controller->getTimings($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertEquals(2, count(json_decode($response->getContent(), true)));
    }

    public function testGetTiming()
    {
        $this->repository->method('find')->willReturn(new Timing(1, '2022-01-01', '10:00', '12:00'));

        $request = new Request();
        $request->attributes->set('id', 1);

        $response = $this->controller->getTiming($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertEquals(1, json_decode($response->getContent(), true)['id']);
    }

    public function testGetTimingNotFound()
    {
        $this->repository->method('find')->willThrowException(new NotFoundHttpException());

        $request = new Request();
        $request->attributes->set('id', 1);

        $response = $this->controller->getTiming($request);

        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
    }

    public function testCreateTiming()
    {
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('query')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('exec')->willReturn(1);
        $this->pdo->method('commit')->willReturn(1);

        $request = new Request();
        $request->request->set('date', '2022-01-01');
        $request->request->set('start_time', '10:00');
        $request->request->set('end_time', '12:00');

        $response = $this->controller->createTiming($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateTiming()
    {
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('query')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('exec')->willReturn(1);
        $this->pdo->method('commit')->willReturn(1);

        $request = new Request();
        $request->attributes->set('id', 1);
        $request->request->set('date', '2022-01-01');
        $request->request->set('start_time', '10:00');
        $request->request->set('end_time', '12:00');

        $response = $this->controller->updateTiming($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteTiming()
    {
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('query')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('exec')->willReturn(1);
        $this->pdo->method('commit')->willReturn(1);

        $request = new Request();
        $request->attributes->set('id', 1);

        $response = $this->controller->deleteTiming($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }
}