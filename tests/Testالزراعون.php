<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class Testالزراعون extends TestCase
{
    private $pdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetالزراعون()
    {
        $this->request->method('getMethod')
            ->willReturn('GET');

        $this->pdo->method('query')
            ->with('SELECT * FROM الزراعون')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new الزراعونController($this->pdo);
        $response = $controller->handle($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostالزراعون()
    {
        $this->request->method('getMethod')
            ->willReturn('POST');

        $this->request->method('getParsedBody')
            ->willReturn([
                'name' => 'Test Farmer',
                'email' => 'test@example.com',
            ]);

        $this->pdo->method('prepare')
            ->with('INSERT INTO الزراعون (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new الزراعونController($this->pdo);
        $response = $controller->handle($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutالزراعون()
    {
        $this->request->method('getMethod')
            ->willReturn('PUT');

        $this->request->method('getParsedBody')
            ->willReturn([
                'id' => 1,
                'name' => 'Updated Farmer',
                'email' => 'updated@example.com',
            ]);

        $this->pdo->method('prepare')
            ->with('UPDATE الزراعون SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new الزراعونController($this->pdo);
        $response = $controller->handle($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteالزراعون()
    {
        $this->request->method('getMethod')
            ->willReturn('DELETE');

        $this->request->method('getParsedBody')
            ->willReturn([
                'id' => 1,
            ]);

        $this->pdo->method('prepare')
            ->with('DELETE FROM الزراعون WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new الزراعونController($this->pdo);
        $response = $controller->handle($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}