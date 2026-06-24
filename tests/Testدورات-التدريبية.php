<?php

namespace App\Tests\Controller;

use App\Controller\TrainingCoursesController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testدورات-التدريبية extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new TrainingCoursesController($this->pdoMock);
    }

    public function testGetAllTrainingCourses()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM training_courses')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getAllTrainingCourses();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetTrainingCourseById()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM training_courses WHERE id = ?', [1])
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getTrainingCourseById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateTrainingCourse()
    {
        $request = new Request([], [], ['name' => 'Course Name', 'description' => 'Course Description']);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO training_courses (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->createTrainingCourse($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateTrainingCourse()
    {
        $request = new Request([], [], ['id' => 1, 'name' => 'Updated Course Name', 'description' => 'Updated Course Description']);
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE training_courses SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->updateTrainingCourse($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteTrainingCourse()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM training_courses WHERE id = ?')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->deleteTrainingCourse(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  `testGetAllTrainingCourses`: Tests the `getAllTrainingCourses` method by mocking the PDO query method to return a PDOStatement object.
2.  `testGetTrainingCourseById`: Tests the `getTrainingCourseById` method by mocking the PDO query method to return a PDOStatement object.
3.  `testCreateTrainingCourse`: Tests the `createTrainingCourse` method by mocking the PDO prepare method to return a PDOStatement object.
4.  `testUpdateTrainingCourse`: Tests the `updateTrainingCourse` method by mocking the PDO prepare method to return a PDOStatement object.
5.  `testDeleteTrainingCourse`: Tests the `deleteTrainingCourse` method by mocking the PDO prepare method to return a PDOStatement object.

Each test case verifies that the expected HTTP status code is returned for the corresponding CRUD operation.