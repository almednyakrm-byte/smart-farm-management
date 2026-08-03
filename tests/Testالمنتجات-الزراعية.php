<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testالمنتجات_الزراعية extends TestCase
{
    private $client;
    private $pdo;

    protected function setUp(): void
    {
        $this->client = new Client();
        $this->pdo = $this->createMock(PDO::class);
    }

    public function testGetAllProducts()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('GET', '/api/products');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateProduct()
    {
        $data = [
            'name' => 'Product 1',
            'price' => 10.99,
        ];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO products (name, price) VALUES (:name, :price)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('POST', '/api/products', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateProduct()
    {
        $data = [
            'name' => 'Product 1',
            'price' => 11.99,
        ];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE products SET name = :name, price = :price WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('PUT', '/api/products/1', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteProduct()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM products WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('DELETE', '/api/products/1');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test class uses the `Client` class from Symfony to simulate HTTP requests to the API. It uses the `createMock` method from PHPUnit to create mock objects for the PDO statements. The `expects` method is used to specify the expected behavior of the mock objects.

The `testGetAllProducts` method tests the GET request to retrieve all products. The `testCreateProduct` method tests the POST request to create a new product. The `testUpdateProduct` method tests the PUT request to update an existing product. The `testDeleteProduct` method tests the DELETE request to delete a product.

Note that you need to replace the `createMock` calls with the actual implementation of the PDO statements.