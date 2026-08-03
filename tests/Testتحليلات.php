// File: Testتحليلات.php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\تحليلاتController;
use App\Repository\تحليلاتRepository;
use App\Entity\تحليلات;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testتحليلات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(تحليلاتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->controller = new تحليلاتController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new Response(json_encode([new تحليلات()]));

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new تحليلات()]);

        $response = $this->controller->getAll();

        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = new Response(json_encode(new تحليلات()));

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new تحليلات());

        $response = $this->controller->getOne(1);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $expectedResponse = new Response(json_encode(new تحليلات()));

        $request = new Request([], [], [], [], [], json_encode([
            'field1' => 'value1',
            'field2' => 'value2',
        ]));

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with(new تحليلات('value1', 'value2'));

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->create($request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new Response(json_encode(new تحليلات()));

        $request = new Request([], [], [], [], [], json_encode([
            'field1' => 'value1',
            'field2' => 'value2',
        ]));

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new تحليلات());

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->update(1, $request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new Response('', Response::HTTP_NO_CONTENT);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new تحليلات());

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with(new تحليلات());

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->delete(1);

        $this->assertEquals($expectedResponse, $response);
    }
}



// File: تحليلاتController.php

namespace App\Controller;

use App\Repository\تحليلاتRepository;
use App\Entity\تحليلات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class تحليلاتController
{
    private $repository;
    private $entityManager;
    private $router;

    public function __construct(
        تحليلاتRepository $repository,
        EntityManagerInterface $entityManager,
        RouterInterface $router
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
        $this->router = $router;
    }

    public function getAll(): Response
    {
        $analyses = $this->repository->findAll();

        return new Response(json_encode($analyses));
    }

    public function getOne(int $id): Response
    {
        $analysis = $this->repository->find($id);

        return new Response(json_encode($analysis));
    }

    public function create(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $analysis = new تحليلات($data['field1'], $data['field2']);

        $this->entityManager->persist($analysis);
        $this->entityManager->flush();

        return new Response(json_encode($analysis));
    }

    public function update(int $id, Request $request): Response
    {
        $analysis = $this->repository->find($id);

        $data = json_decode($request->getContent(), true);

        $analysis->setField1($data['field1']);
        $analysis->setField2($data['field2']);

        $this->entityManager->flush();

        return new Response(json_encode($analysis));
    }

    public function delete(int $id): Response
    {
        $analysis = $this->repository->find($id);

        $this->entityManager->remove($analysis);
        $this->entityManager->flush();

        return new Response('', Response::HTTP_NO_CONTENT);
    }
}