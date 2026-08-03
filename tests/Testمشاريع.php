<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProjectsController;
use App\Repository\ProjectsRepository;
use App\Entity\Project;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testمشاريع extends TestCase
{
    private $controller;
    private $repository;
    private $project;

    protected function setUp(): void
    {
        $this->project = new Project();
        $this->project->setId(1);
        $this->project->setName('Test Project');

        $this->repository = Mockery::mock(ProjectsRepository::class);
        $this->repository->shouldReceive('findAll')->andReturn([$this->project]);
        $this->repository->shouldReceive('find')->with(1)->andReturn($this->project);
        $this->repository->shouldReceive('save')->with($this->project)->andReturn($this->project);
        $this->repository->shouldReceive('remove')->with($this->project)->andReturn(true);

        $this->controller = new ProjectsController($this->repository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testGetAll()
    {
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Test Project'], json_decode($response->getContent(), true));
    }

    public function testGetOne()
    {
        $response = $this->controller->getOne(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Test Project'], json_decode($response->getContent(), true));
    }

    public function testCreate()
    {
        $request = new Request();
        $request->request->set('name', 'New Project');
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['id' => 2, 'name' => 'New Project'], json_decode($response->getContent(), true));
    }

    public function testUpdate()
    {
        $request = new Request();
        $request->request->set('name', 'Updated Project');
        $response = $this->controller->update(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Updated Project'], json_decode($response->getContent(), true));
    }

    public function testDelete()
    {
        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// ProjectsController.php

namespace App\Controller;

use App\Repository\ProjectsRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ProjectsController
{
    private $repository;

    public function __construct(ProjectsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return new Response(json_encode($this->repository->findAll()), Response::HTTP_OK);
    }

    public function getOne($id)
    {
        return new Response(json_encode($this->repository->find($id)), Response::HTTP_OK);
    }

    public function create(Request $request)
    {
        $project = new Project();
        $project->setName($request->request->get('name'));
        $this->repository->save($project);
        return new Response(json_encode($project), Response::HTTP_CREATED);
    }

    public function update($id, Request $request)
    {
        $project = $this->repository->find($id);
        $project->setName($request->request->get('name'));
        $this->repository->save($project);
        return new Response(json_encode($project), Response::HTTP_OK);
    }

    public function delete($id)
    {
        $this->repository->remove($this->repository->find($id));
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// ProjectsRepository.php

namespace App\Repository;

use App\Entity\Project;

interface ProjectsRepository
{
    public function findAll(): array;
    public function find($id): ?Project;
    public function save(Project $project): Project;
    public function remove(Project $project): bool;
}



// Project.php

namespace App\Entity;

class Project
{
    private $id;
    private $name;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId($id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName($name): self
    {
        $this->name = $name;
        return $this;
    }
}