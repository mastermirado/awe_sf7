<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_list', methods:['get'])]
    public function index(): Response
    {
        return new Response();
    }

    #[Route('/products/create', name: 'product_create', methods:['get'])]
    public function create() : Response {
        return new Response('Product creation');
    }

    #[Route('/products', name: 'product_store', methods:['post'])]
    public function store(EntityManagerInterface $entityManager, ValidatorInterface $validator){
        $product = new Product();
        $product->setName('ceci est un test');
        $product->setPrice(1999);
        $product->setDescription('Ergonomic and stylish!');

        $errors = $validator->validate($product);
        if (count($errors) > 0) {
            return new Response((string) $errors, 400);
        }

        // tell Doctrine you want to (eventually) save the Product (no queries yet)
        $entityManager->persist($product);

        // actually executes the queries (i.e. the INSERT query)
        $entityManager->flush();

        return new Response('Saved new product with id '.$product->getId());
    }

    #[Route('/products/{id}', name: 'product_show', methods:['get'])]
    public function show(EntityManagerInterface $entityManager, int $id): Response
    {
        $product = $entityManager->getRepository(Product::class)->find($id);

        if (!$product) {
            throw $this->createNotFoundException(
                'No product found for id '.$id
            );
        }

        return new Response('Check out this great product: '.$product->getName());
    }

    #[Route('/products/{id}/edit', name: 'product_edit', methods:['get'])]
    public function edit(Product $product): Response
    {
        return new Response('You are going to edit this product: '.$product->getName());
    }

    #[Route('/products/{id}', name: 'product_update', methods:['put', 'patch'])]
    public function update(EntityManagerInterface $entityManager, Product $product): Response
    {
        $product->setName('New product name!');
        $entityManager->flush();

        return $this->redirectToRoute('product_show', [
            'id' => $product->getId()
        ]);
    }

    #[Route('/products/{id}', name: 'product_delete', methods:['delete'])]
    public function delete(EntityManagerInterface $entityManager, Product $product): Response {
        $entityManager->remove($product);
        $entityManager->flush();

        return new Response('Product ' . $product->getName() . 'has been deleted successfully');
    }
}
