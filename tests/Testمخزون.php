<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\StockController;
use App\Repository\StockRepository;
use App\Entity\Stock;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testمخزون extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(StockRepository::class);
        $this->controller = new StockController($this->repository);
    }

    public function testGetStocks(): void
    {
        $stocks = [
            new Stock('stock1', 10),
            new Stock('stock2', 20),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($stocks);

        $response = $this->controller->getStocks();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($stocks), $response->getContent());
    }

    public function testGetStock(): void
    {
        $stock = new Stock('stock1', 10);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('stock1')
            ->willReturn($stock);

        $response = $this->controller->getStock('stock1');

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($stock), $response->getContent());
    }

    public function testGetStockNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('stock1')
            ->willReturn(null);

        $this->controller->getStock('stock1');
    }

    public function testCreateStock(): void
    {
        $stock = new Stock('stock1', 10);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($stock);

        $request = new Request([], [], ['stock' => 'stock1', 'quantity' => 10]);
        $response = $this->controller->createStock($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($stock), $response->getContent());
    }

    public function testUpdateStock(): void
    {
        $stock = new Stock('stock1', 10);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('stock1')
            ->willReturn($stock);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($stock);

        $request = new Request([], [], ['stock' => 'stock1', 'quantity' => 20]);
        $response = $this->controller->updateStock('stock1', $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($stock), $response->getContent());
    }

    public function testUpdateStockNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('stock1')
            ->willReturn(null);

        $request = new Request([], [], ['stock' => 'stock1', 'quantity' => 20]);
        $this->controller->updateStock('stock1', $request);
    }

    public function testDeleteStock(): void
    {
        $stock = new Stock('stock1', 10);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('stock1')
            ->willReturn($stock);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($stock);

        $response = $this->controller->deleteStock('stock1');

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteStockNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('stock1')
            ->willReturn(null);

        $this->controller->deleteStock('stock1');
    }
}


This test file covers the following scenarios:

- `testGetStocks()`: Tests the `getStocks` method, which should return a list of all stocks.
- `testGetStock()`: Tests the `getStock` method, which should return a single stock by its ID.
- `testGetStockNotFound()`: Tests the `getStock` method when the stock is not found.
- `testCreateStock()`: Tests the `createStock` method, which should create a new stock.
- `testUpdateStock()`: Tests the `updateStock` method, which should update an existing stock.
- `testUpdateStockNotFound()`: Tests the `updateStock` method when the stock is not found.
- `testDeleteStock()`: Tests the `deleteStock` method, which should delete a stock.
- `testDeleteStockNotFound()`: Tests the `deleteStock` method when the stock is not found.

Note that this test file assumes that the `StockController` class has the following methods:

- `getStocks()`: Returns a list of all stocks.
- `getStock($id)`: Returns a single stock by its ID.
- `createStock(Request $request)`: Creates a new stock based on the request data.
- `updateStock($id, Request $request)`: Updates an existing stock based on the request data.
- `deleteStock($id)`: Deletes a stock by its ID.

Also, this test file assumes that the `StockRepository` class has the following methods:

- `findAll()`: Returns a list of all stocks.
- `find($id)`: Returns a single stock by its ID.
- `save(Stock $stock)`: Saves a stock.
- `remove(Stock $stock)`: Removes a stock.