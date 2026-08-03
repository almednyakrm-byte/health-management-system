<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\StatistiqueController;
use App\Repository\StatistiqueRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestStatistique extends TestCase
{
    private $statistiqueController;
    private $statistiqueRepository;
    private $router;

    protected function setUp(): void
    {
        $this->statistiqueRepository = $this->createMock(StatistiqueRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->statistiqueController = new StatistiqueController($this->statistiqueRepository, $this->router);
    }

    public function testGetAllStats()
    {
        $this->statistiqueRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Statistique 1'],
                ['id' => 2, 'name' => 'Statistique 2'],
            ]);

        $request = new Request();
        $response = $this->statistiqueController->getAllStats($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateStatistique()
    {
        $this->statistiqueRepository->expects($this->once())
            ->method('save')
            ->with(['name' => 'Statistique 1']);

        $request = new Request([], ['name' => 'Statistique 1']);
        $response = $this->statistiqueController->createStatistique($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateStatistique()
    {
        $this->statistiqueRepository->expects($this->once())
            ->method('findOneById')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Statistique 1']);

        $this->statistiqueRepository->expects($this->once())
            ->method('save')
            ->with(['id' => 1, 'name' => 'Statistique 2']);

        $request = new Request([], ['id' => 1, 'name' => 'Statistique 2']);
        $response = $this->statistiqueController->updateStatistique($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteStatistique()
    {
        $this->statistiqueRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request([], ['id' => 1]);
        $response = $this->statistiqueController->deleteStatistique($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test class covers the CRUD operations for the 'إحصائيات' module. It uses PHPUnit's mocking feature to simulate the behavior of the `StatistiqueRepository` and `RouterInterface` classes. The `setUp` method is used to create instances of these classes and inject them into the `StatistiqueController` instance.

Each test method covers a specific CRUD operation:

*   `testGetAllStats`: Tests the `getAllStats` method, which retrieves all statistics from the database.
*   `testCreateStatistique`: Tests the `createStatistique` method, which creates a new statistic in the database.
*   `testUpdateStatistique`: Tests the `updateStatistique` method, which updates an existing statistic in the database.
*   `testDeleteStatistique`: Tests the `deleteStatistique` method, which deletes a statistic from the database.

Each test method uses the `expects` method to specify the expected behavior of the mocked objects. The `willReturn` method is used to specify the expected return value of the mocked methods. The `assertInstanceOf` method is used to verify that the response is an instance of the expected class, and the `assertEquals` method is used to verify that the response status code matches the expected value.