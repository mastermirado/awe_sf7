### Doctrine
# php bin/console doctrine:migrations:diff ( en mieux make:migration )
ex:
#[ORM\Column(length: 255)] => #[ORM\Column(length: 20)]

# to run just one migration
doctrine:migrations:execute

# validator component
if not present install via composer require symfony/validator

# on Read, fetch automatically
#[Route('/product/{id}/comments/{comment_id}')]
public function show(
    Product $product,
    #[MapEntity(expr: 'repository.find(comment_id)')]
    Comment $comment
): Response {
}

# lazy loading vs join
$product = $productRepository->find($id); // we have only the product
$category = $product->getCategory(); // we have proxi category
$categoryName = $category->getName(); // here we have the category entity

2 requests is done to get the category

To avoid this use join in dql

$query = $entityManager->createQuery(
            'SELECT p, c
            FROM App\Entity\Product p
            INNER JOIN p.category c
            WHERE p.id = :id'
        )->setParameter('id', $productId);



