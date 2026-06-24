<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProfesseursController;
use App\Repository\ProfesseursRepository;
use App\Entity\Professeurs;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class TestProfesseurs extends TestCase
{
    private $professeursController;
    private $professeursRepository;
    private $router;
    private $request;
    private $pdo;

    protected function setUp(): void
    {
        $this->professeursRepository = $this->createMock(ProfesseursRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->professeursController = new ProfesseursController(
            $this->professeursRepository,
            $this->router,
            $this->pdo
        );
    }

    public function testGetProfesseurs()
    {
        $expectedResponse = new JsonResponse(['professeurs' => ['professeur1', 'professeur2']]);

        $this->professeursRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn(['professeur1', 'professeur2']);

        $response = $this->professeursController->getProfesseurs($this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateProfesseur()
    {
        $professeur = new Professeurs();
        $professeur->setName('Professeur1');
        $professeur->setEmail('professeur1@example.com');

        $expectedResponse = new JsonResponse(['message' => 'Professeur created successfully']);

        $this->professeursRepository
            ->expects($this->once())
            ->method('save')
            ->with($professeur)
            ->willReturn(true);

        $this->request
            ->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Professeur1', 'email' => 'professeur1@example.com']);

        $response = $this->professeursController->createProfesseur($this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateProfesseur()
    {
        $professeur = new Professeurs();
        $professeur->setId(1);
        $professeur->setName('Professeur1');
        $professeur->setEmail('professeur1@example.com');

        $expectedResponse = new JsonResponse(['message' => 'Professeur updated successfully']);

        $this->professeursRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($professeur);

        $this->professeursRepository
            ->expects($this->once())
            ->method('save')
            ->with($professeur)
            ->willReturn(true);

        $this->request
            ->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Professeur1', 'email' => 'professeur1@example.com']);

        $response = $this->professeursController->updateProfesseur(1, $this->request);

        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteProfesseur()
    {
        $expectedResponse = new JsonResponse(['message' => 'Professeur deleted successfully']);

        $this->professeursRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new Professeurs());

        $this->professeursRepository
            ->expects($this->once())
            ->method('remove')
            ->with(new Professeurs())
            ->willReturn(true);

        $response = $this->professeursController->deleteProfesseur(1);

        $this->assertEquals($expectedResponse, $response);
    }
}