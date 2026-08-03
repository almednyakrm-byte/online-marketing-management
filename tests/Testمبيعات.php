<?php

namespace App\Tests\Controller;

use App\Controller\MبيعاتController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testمبيعات extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new مبيعاتController($this->pdoMock);
    }

    public function testGetAll(): void
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مبيعات')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $response = $this->controller->getAll($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreate(): void
    {
        $data = [
            'field1' => 'value1',
            'field2' => 'value2',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مبيعات (field1, field2) VALUES (:field1, :field2)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['data' => $data]);
        $response = $this->controller->create($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdate(): void
    {
        $data = [
            'field1' => 'value1',
            'field2' => 'value2',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مبيعات SET field1 = :field1, field2 = :field2 WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['data' => $data, 'id' => 1]);
        $response = $this->controller->update($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDelete(): void
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مبيعات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['id' => 1]);
        $response = $this->controller->delete($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'مبيعات' module. It uses PHPUnit's mocking capabilities to simulate the PDO statements and verify the expected behavior of the controller. The tests cover the following scenarios:

- `testGetAll`: Verifies that the `getAll` method returns a successful response (200) when querying the 'مبيعات' table.
- `testCreate`: Verifies that the `create` method returns a successful response (201) when inserting a new record into the 'مبيعات' table.
- `testUpdate`: Verifies that the `update` method returns a successful response (200) when updating an existing record in the 'مبيعات' table.
- `testDelete`: Verifies that the `delete` method returns a successful response (200) when deleting a record from the 'مبيعات' table.