<?php

namespace App\DTO\Article;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateArticleDTO
{
    public function __construct(
        #[Assert\NotBlank(message: 'Le titre de la categorie est obligatoire')]
        #[Assert\Length(
            min: 3,
            max: 100,
            minMessage: 'Le titre doit contenir au moins {{ limit }} caracteres',
            maxMessage: 'Le titre ne doit passer {{ limit }} caracteres',
        )]
        public string $title = "",

        #[Assert\Length(
            max: 500,
            maxMessage: "La description ne peut pas depasser {{ limit }} caracteres"
        )]
        public ?string $description = null,

        #[Assert\NotBlank(message: 'la categorie est obligatoire')]
        public int $categoryId

    ) {}
}
