<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class Testالمشاركين extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetالمشاركين()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM المشاركين')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]);

        $المشاركينController = new المشاركينController($this->pdo);
        $result = $المشاركينController->getالمشاركين($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe'],
        ], json_decode($result->getBody()->getContents(), true));
    }

    public function testPostالمشاركين()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO المشاركين (name) VALUES (:name)')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'John Doe');

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'John Doe']);

        $المشاركينController = new المشاركينController($this->pdo);
        $result = $المشاركينController->postالمشاركين($this->request, $this->response);

        $this->assertEquals(201, $result->getStatusCode());
        $this->assertEquals(['message' => 'المشارك created successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testPutالمشاركين()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE المشاركين SET name = :name WHERE id = :id')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'John Doe');

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'John Doe']);

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $المشاركينController = new المشاركينController($this->pdo);
        $result = $المشاركينController->putالمشاركين($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'المشارك updated successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testDeleteالمشاركين()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM المشاركين WHERE id = :id')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $المشاركينController = new المشاركينController($this->pdo);
        $result = $المشاركينController->deleteالمشاركين($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'المشارك deleted successfully'], json_decode($result->getBody()->getContents(), true));
    }
}