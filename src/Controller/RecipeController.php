<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Entity\User;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/recipe')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
final class RecipeController extends AbstractController
{
    #[Route(name: 'app_recipe_index', methods: ['GET'])]
    public function index(RecipeRepository $recipeRepository): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();
        $recipes = $recipeRepository->findByAuthor($currentUser);

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
        ]);
    }

    #[Route('/new', name: 'app_recipe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $recipe = new Recipe();
        $form = $this->createForm(RecipeType::class, $recipe, [
            'user' => $currentUser,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var User $currentUser */
            $currentUser = $this->getUser();
            $recipe->setAuthor($currentUser);

            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();
                $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/recipe';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                try {
                    $imageFile->move($uploadDir, $newFilename);
                    $recipe->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('danger', 'เกิดข้อผิดพลาดในการอัพโหลดรูป');
                }
            }

            $entityManager->persist($recipe);
            $entityManager->flush();

            $this->addFlash('success', 'เพิ่มสูตรอาหารเรียบร้อยแล้ว');
            return $this->redirectToRoute('app_recipe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('recipe/new.html.twig', [
            'recipe' => $recipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_recipe_show', methods: ['GET'])]
    public function show(Recipe $recipe): Response
    {
        if ($recipe->getAuthor() !== $this->getUser()) {
            $this->addFlash('error', 'คุณไม่มีสิทธิ์เข้าถึงสูตรอาหารนี้');
            return $this->redirectToRoute('app_recipe_index');
        }

        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe,
        ]);
    }

    #[Route('/edit/{id}', name: 'app_recipe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Recipe $recipe, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        if ($recipe->getAuthor() !== $this->getUser()) {
            $this->addFlash('error', 'คุณไม่มีสิทธิ์เข้าถึงสูตรอาหารนี้');
            return $this->redirectToRoute('app_recipe_index');
        }

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $form = $this->createForm(RecipeType::class, $recipe, [
            'user' => $currentUser,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();
                $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/recipe';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                try {
                    $imageFile->move($uploadDir, $newFilename);
                    $recipe->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('danger', 'เกิดข้อผิดพลาดในการอัพโหลดรูป');
                }
            }
            $entityManager->flush();

            $this->addFlash('success', 'อัปเดตสูตรอาหารเรียบร้อยแล้ว');
            return $this->redirectToRoute('app_recipe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('recipe/edit.html.twig', [
            'recipe' => $recipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_recipe_delete', methods: ['POST'])]
    public function delete(Request $request, Recipe $recipe, EntityManagerInterface $entityManager): Response
    {
        if ($recipe->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException('คุณไม่มีสิทธิ์ลบสูตรอาหารนี้.');
        }

        if ($this->isCsrfTokenValid('delete' . $recipe->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($recipe);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_recipe_index', [], Response::HTTP_SEE_OTHER);
    }
}
