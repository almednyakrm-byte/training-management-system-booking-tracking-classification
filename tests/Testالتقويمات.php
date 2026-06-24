<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\التقويماتController;
use App\Repository\التقويماتRepository;
use App\Entity\التقويمات;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use PHPUnit\Framework\MockObject\MockObject;

class Testالتقويمات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $serializer;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(التقويماتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->serializer = $this->createMock(SerializerInterface::class);
        $this->controller = new التقويماتController($this->repository, $this->entityManager, $this->serializer);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn(new التقويمات());
        $response = $this->controller->getOne(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPost()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new التقويمات());
        $request = new Request([], [], ['CONTENT_TYPE' => 'application/json'], '{"name": "test"}');
        $response = $this->controller->post($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPut()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn(new التقويمات());
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new التقويمات());
        $request = new Request([], [], ['CONTENT_TYPE' => 'application/json'], '{"name": "test"}');
        $response = $this->controller->put(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn(new التقويمات());
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with(new التقويمات());
        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\التقويماتController.php
namespace App\Controller;

use App\Repository\التقويماتRepository;
use App\Entity\التقويمات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;

class التقويماتController
{
    private $repository;
    private $entityManager;
    private $serializer;

    public function __construct(
        التقويماتRepository $repository,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
        $this->serializer = $serializer;
    }

    public function getAll()
    {
        $data = $this->repository->findAll();
        return new JsonResponse(['data' => $data]);
    }

    public function getOne($id)
    {
        $data = $this->repository->findOneBy(['id' => $id]);
        return new JsonResponse(['data' => $data]);
    }

    public function post(Request $request)
    {
        $data = $this->serializer->deserialize($request->getContent(), التقويمات::class, 'json');
        $this->repository->save($data);
        return new JsonResponse(['data' => $data]);
    }

    public function put($id, Request $request)
    {
        $data = $this->repository->findOneBy(['id' => $id]);
        $data = $this->serializer->deserialize($request->getContent(), التقويمات::class, 'json');
        $this->repository->save($data);
        return new JsonResponse(['data' => $data]);
    }

    public function delete($id)
    {
        $data = $this->repository->findOneBy(['id' => $id]);
        $this->entityManager->remove($data);
        return new JsonResponse(['data' => $data]);
    }
}