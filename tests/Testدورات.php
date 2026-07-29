<?php

namespace App\Tests\Controller;

use App\Controller\CourseController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class Testدورات extends TestCase
{
    private $controller;
    private $router;
    private $tokenStorage;
    private $pdo;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->controller = new CourseController($this->router, $this->tokenStorage, $this->pdo);
    }

    public function testGetCourses()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM courses')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->attributes->set('page', 1);

        $response = $this->controller->getCourses($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateCourse()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO courses (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->request->set('name', 'Course Name');
        $request->request->set('description', 'Course Description');

        $response = $this->controller->createCourse($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateCourse()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE courses SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->request->set('id', 1);
        $request->request->set('name', 'Updated Course Name');
        $request->request->set('description', 'Updated Course Description');

        $response = $this->controller->updateCourse($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteCourse()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM courses WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->request->set('id', 1);

        $response = $this->controller->deleteCourse($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}