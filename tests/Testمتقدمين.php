<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\متقدمينController;
use App\Repository\متقدمينRepository;
use App\Entity\متقدمين;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testمتقدمين extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(متقدمينRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->controller = new متقدمينController($this->repository, $this->entityManager);
    }

    public function testGetAll()
    {
        $expectedResponse = new Response(json_encode([new متقدمين()]));

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new متقدمين()]);

        $response = $this->controller->getAll($this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = new Response(json_encode(new متقدمين()));

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new متقدمين());

        $this->request->expects($this->once())
            ->method('get')
            ->with('id')
            ->willReturn(1);

        $response = $this->controller->getOne($this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $expectedResponse = new Response(json_encode(new متقدمين()));

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with(new متقدمين());

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(json_encode(['name' => 'test']));

        $response = $this->controller->create($this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new Response(json_encode(new متقدمين()));

        $this->entityManager->expects($this->once())
            ->method('merge')
            ->with(new متقدمين());

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('get')
            ->with('id')
            ->willReturn(1);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(json_encode(['name' => 'test']));

        $response = $this->controller->update($this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new Response('Deleted');

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with(new متقدمين());

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('get')
            ->with('id')
            ->willReturn(1);

        $response = $this->controller->delete($this->request);

        $this->assertEquals($expectedResponse, $response);
    }
}


Note: This code assumes that the `متقدمينController` class has the following methods:

- `getAll(Request $request)`
- `getOne(Request $request)`
- `create(Request $request)`
- `update(Request $request)`
- `delete(Request $request)`

Also, it assumes that the `متقدمينRepository` class has the following methods:

- `findAll()`
- `find($id)`

And the `متقدمين` entity has a constructor that takes no arguments.