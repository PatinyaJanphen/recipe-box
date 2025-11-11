<?php

namespace App\Controller;

use App\Entity\Favorite;
use App\Entity\Recipe;
use App\Entity\User;
use App\Repository\FavoriteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class FavoriteController extends AbstractController
{
    #[Route('/favorite', name: 'app_favorite')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(FavoriteRepository $favoriteRepository): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $favorites = $favoriteRepository->findByAuthor($currentUser);

        return $this->render('favorite/index.html.twig', [
            'controller_name' => 'FavoriteController',
            'favorites' => $favorites,
        ]);
    }

    #[Route('/add/{id}', name: 'app_favorite_add', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function add(Request $request, Recipe $recipe, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('favorite' . $recipe->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF Token.');
        }

        /** @var User $user */
        $user = $this->getUser();

        $existingFavorite = $entityManager->getRepository(Favorite::class)
            ->findOneBy(['user' => $user, 'recipe' => $recipe]);

        if (!$existingFavorite) {
            try {
                $favorite = new Favorite();
                $favorite->setUser($user);
                $favorite->setRecipe($recipe);

                $entityManager->persist($favorite);
                $entityManager->flush();
                $this->addFlash('success', 'บันทึกสูตรนี้เป็นรายการโปรดแล้ว');
            } catch (\Exception $e) {
                $this->addFlash('error', 'ไม่สามารถบันทึกรายการโปรดได้: ตรวจสอบฐานข้อมูล');
            }
        }

        return $this->redirectToRoute('app_home_show', ['id' => $recipe->getId()]);
    }

    #[Route('/remove/{id}', name: 'app_favorite_remove', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function remove(Request $request, Recipe $recipe, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('favorite' . $recipe->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF Token.');
        }

        /** @var User $user */
        $user = $this->getUser();

        $favorite = $entityManager->getRepository(Favorite::class)
            ->findOneBy(['user' => $user, 'recipe' => $recipe]);

        if ($favorite) {
            $entityManager->remove($favorite);
            $entityManager->flush();
            $this->addFlash('success', 'นำออกจากรายการโปรดแล้ว');
        }

        return $this->redirectToRoute('app_home_show', ['id' => $recipe->getId()]);
    }
}
