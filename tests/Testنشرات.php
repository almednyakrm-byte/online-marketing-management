<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\PublisherRepository;
use App\Entity\Publisher;
use App\Controller\PublisherController;

class Testنشرات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(PublisherRepository::class);
        $this->controller = new PublisherController($this->repository);
    }

    public function testGetAllPublishers()
    {
        $expectedResponse = [
            ['id' => 1, 'name' => 'Publisher 1'],
            ['id' => 2, 'name' => 'Publisher 2'],
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse);

        $request = new Request();
        $response = $this->controller->getAllPublishers($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetPublisherById()
    {
        $expectedResponse = ['id' => 1, 'name' => 'Publisher 1'];

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse);

        $request = new Request();
        $response = $this->controller->getPublisherById($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetPublisherByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->controller->getPublisherById($request, 1);
    }

    public function testCreatePublisher()
    {
        $publisher = new Publisher();
        $publisher->setName('Publisher 1');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($publisher)
            ->willReturn($publisher);

        $request = new Request([], [], ['name' => 'Publisher 1']);
        $response = $this->controller->createPublisher($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Publisher 1'], json_decode($response->getContent(), true));
    }

    public function testUpdatePublisher()
    {
        $publisher = new Publisher();
        $publisher->setId(1);
        $publisher->setName('Publisher 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($publisher);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($publisher)
            ->willReturn($publisher);

        $request = new Request([], [], ['name' => 'Publisher 1']);
        $response = $this->controller->updatePublisher($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Publisher 1'], json_decode($response->getContent(), true));
    }

    public function testUpdatePublisherNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $publisher = new Publisher();
        $publisher->setId(1);
        $publisher->setName('Publisher 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request([], [], ['name' => 'Publisher 1']);
        $this->controller->updatePublisher($request, 1);
    }

    public function testDeletePublisher()
    {
        $publisher = new Publisher();
        $publisher->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($publisher);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($publisher);

        $request = new Request();
        $response = $this->controller->deletePublisher($request, 1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeletePublisherNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $publisher = new Publisher();
        $publisher->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->controller->deletePublisher($request, 1);
    }
}