<?php

namespace App\Controller;

use App\Entity\Recipe;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RecipeRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(Request $request, RecipeRepository $recipeRepository): Response
    {
        $q = trim((string) $request->query->get('q', ''));
        if ($q !== '') {
            $recipes = $recipeRepository->searchPublic($q, 30);
        } else {
            $recipes = $recipeRepository->findLastPublic(6);
        }

        return $this->render('home/index.html.twig', [
            'recipes' => $recipes,
            'q' => $q,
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
