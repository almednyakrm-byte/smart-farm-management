<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المزارعController;
use App\Repository\المزارعRepository;
use App\Entity\المزارع;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالمزارع extends TestCase
{
    private $controller;
    private $repository;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(المزارعRepository::class);
        $this->controller = new المزارعController($this->repository);
        $this->request = $this->createMock(Request::class);
    }

    public function testGetAll(): void
    {
        $expectedResponse = new Response(json_encode([new المزارع()]));

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new المزارع()]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne(): void
    {
        $expectedResponse = new Response(json_encode(new المزارع()));

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new المزارع());

        $this->request->expects($this->once())
            ->method('get')
            ->with('id')
            ->willReturn(1);

        $response = $this->controller->getOne($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate(): void
    {
        $expectedResponse = new Response(json_encode(new المزارع()));

        $this->repository->expects($this->once())
            ->method('create')
            ->with(new المزارع())
            ->willReturn(new المزارع());

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'المزارع']);

        $response = $this->controller->create($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $expectedResponse = new Response(json_encode(new المزارع()));

        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, new المزارع())
            ->willReturn(new المزارع());

        $this->request->expects($this->once())
            ->method('get')
            ->with('id')
            ->willReturn(1);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'المزارع']);

        $response = $this->controller->update($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete(): void
    {
        $expectedResponse = new Response('Deleted');

        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $this->request->expects($this->once())
            ->method('get')
            ->with('id')
            ->willReturn(1);

        $response = $this->controller->delete($this->request);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\المزارعController.php

namespace App\Controller;

use App\Repository\المزارعRepository;
use App\Entity\المزارع;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class المزارعController
{
    private $repository;

    public function __construct(المزارعRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(Request $request): Response
    {
        return new Response(json_encode($this->repository->findAll()));
    }

    public function getOne(Request $request): Response
    {
        $id = $request->get('id');
        return new Response(json_encode($this->repository->find($id)));
    }

    public function create(Request $request): Response
    {
        $data = $request->request->all();
        $entity = new المزارع();
        $entity->setName($data['name']);
        return new Response(json_encode($this->repository->create($entity)));
    }

    public function update(Request $request): Response
    {
        $id = $request->get('id');
        $data = $request->request->all();
        $entity = new المزارع();
        $entity->setName($data['name']);
        return new Response(json_encode($this->repository->update($id, $entity)));
    }

    public function delete(Request $request): Response
    {
        $id = $request->get('id');
        $this->repository->delete($id);
        return new Response('Deleted');
    }
}