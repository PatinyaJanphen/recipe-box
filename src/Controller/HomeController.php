<?php

namespace App\Controller;

use App\Entity\Recipe;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecipeRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(RecipeRepository $recipeRepository): Response
    {
        $lastRecipes = $recipeRepository->findLastPublic(6);
        return $this->render('home/index.html.twig', [
            'recipes' => $lastRecipes,
        ]);
    }

    #[Route('/recipe/ugc/{id}', name: 'app_home_show')]
    public function show(Recipe $recipe): Response
    {
        return $this->render('home/show.html.twig', [
            'recipe' => $recipe,
        ]);
    }
}
