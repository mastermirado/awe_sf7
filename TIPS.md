### Doctrine
# php bin/console doctrine:migrations:diff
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




