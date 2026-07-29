<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PDO;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(طلابRepository::class);
        $this->controller = new طلابController($this->repository);
    }

    public function testGetAll()
    {
        $expectedResponse = ['طلاب' => ['id' => 1, 'name' => 'John']];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $expectedResponse = ['id' => 1, 'name' => 'John'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse);
        $response = $this->controller->getById(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $student = new طلاب();
        $student->setName('John');
        $this->repository->expects($this->once())
            ->method('save')
            ->with($student);
        $response = $this->controller->create($student);
        $this->assertEquals($student, $response);
    }

    public function testUpdate()
    {
        $student = new طلاب();
        $student->setId(1);
        $student->setName('John');
        $this->repository->expects($this->once())
            ->method('update')
            ->with($student);
        $response = $this->controller->update(1, $student);
        $this->assertEquals($student, $response);
    }

    public function testDelete()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);
        $response = $this->controller->delete(1);
        $this->assertTrue($response);
    }
}



// App\Controller\طلابController.php

namespace App\Controller;

use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\JsonResponse;

class طلابController
{
    private $repository;

    public function __construct(طلابRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->findAll();
    }

    public function getById($id)
    {
        return $this->repository->find($id);
    }

    public function create(طلاب $student)
    {
        $this->repository->save($student);
        return $student;
    }

    public function update($id, طلاب $student)
    {
        $this->repository->update($student);
        return $student;
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        return true;
    }
}