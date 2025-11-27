<?php

namespace App\Controller;

use App\Document\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CategoryController extends AbstractController
{
    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    #[Route('/category/manage', name: 'category_manage')]
    public function manage(): Response
    {
        $categories = $this->categoryRepository->findAll();

        return $this->render('categories/manage.html.twig', [
            'categories' => $categories
        ]);
    }

    #[Route('/category/new', name: 'category_new', methods: ['GET','POST'])]
    public function new(Request $request): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->categoryRepository->save($category);
            return $this->redirectToRoute('category_manage');
        }

        return $this->render('categories/form.html.twig', [
            'form' => $form->createView(),
            'edit' => false
        ]);
    }

    #[Route('/category/edit/{id}', name: 'category_edit', methods: ['GET','POST'])]
    public function edit(string $id, Request $request): Response
    {
        $category = $this->categoryRepository->find($id);
        if (!$category) {
            throw $this->createNotFoundException('Catégorie non trouvée');
        }

        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->categoryRepository->save($category);
            return $this->redirectToRoute('category_manage');
        }

        return $this->render('categories/form.html.twig', [
            'form' => $form->createView(),
            'edit' => true,
            'category' => $category
        ]);
    }

    #[Route('/category/delete/{id}', name: 'category_delete', methods: ['GET','POST'])]
    public function delete(string $id): Response
    {
        $category = $this->categoryRepository->find($id);
        if ($category) {
            $this->categoryRepository->delete($category);
        }

        return $this->redirectToRoute('category_manage');
    }
}
