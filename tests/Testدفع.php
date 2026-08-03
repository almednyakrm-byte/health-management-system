<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\PaymentController;
use App\Repository\PaymentRepository;
use App\Entity\Payment;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testدفع extends TestCase
{
    private $controller;
    private $repository;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(PaymentRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new PaymentController($this->repository, $this->router);
    }

    public function testGetPayments()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Payment()]);

        $request = new Request();
        $response = $this->controller->getPayments($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetPayment()
    {
        $payment = new Payment();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($payment);

        $request = new Request();
        $response = $this->controller->getPayment($request, 1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreatePayment()
    {
        $payment = new Payment();
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->anything())
            ->willReturn($payment);

        $request = new Request();
        $request->request->set('name', 'payment name');
        $request->request->set('amount', 100);

        $response = $this->controller->createPayment($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdatePayment()
    {
        $payment = new Payment();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($payment);
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->anything())
            ->willReturn($payment);

        $request = new Request();
        $request->request->set('name', 'payment name updated');
        $request->request->set('amount', 200);

        $response = $this->controller->updatePayment($request, 1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeletePayment()
    {
        $payment = new Payment();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($payment);
        $this->repository->expects($this->once())
            ->method('remove')
            ->with($this->anything());

        $request = new Request();
        $response = $this->controller->deletePayment($request, 1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}