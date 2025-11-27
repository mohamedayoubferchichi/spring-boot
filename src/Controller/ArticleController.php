<?php

namespace App\Controller;

use App\Document\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ArticleController extends AbstractController
{
    private ArticleRepository $articleRepository;
    private CategoryRepository $categoryRepository;

    public function __construct(ArticleRepository $articleRepository, CategoryRepository $categoryRepository)
    {
        $this->articleRepository = $articleRepository;
        $this->categoryRepository = $categoryRepository;
    }

    #[Route('/article/manage', name: 'article_manage')]
    public function manage(): Response
    {
        $articles = $this->articleRepository->findAll();

        return $this->render('articles/manage.html.twig', [
            'articles' => $articles
        ]);
    }

    #[Route('/article/new', name: 'article_new', methods: ['GET','POST'])]
    public function new(Request $request): Response
    {
        $article = new Article();
        $categories = $this->categoryRepository->findAll();
        $form = $this->createForm(ArticleType::class, $article, ['categories' => $categories]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->articleRepository->save($article);
            return $this->redirectToRoute('article_manage');
        }

        return $this->render('articles/form.html.twig', [
            'form' => $form->createView(),
            'edit' => false
        ]);
    }

    #[Route('/article/edit/{id}', name: 'article_edit', methods: ['GET','POST'])]
    public function edit(string $id, Request $request): Response
    {
        $article = $this->articleRepository->find($id);
        if (!$article) {
            throw $this->createNotFoundException('Article non trouvé');
        }

        $categories = $this->categoryRepository->findAll();
        $form = $this->createForm(ArticleType::class, $article, ['categories' => $categories]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->articleRepository->save($article);
            return $this->redirectToRoute('article_manage');
        }

        return $this->render('articles/form.html.twig', [
            'form' => $form->createView(),
            'edit' => true,
            'article' => $article
        ]);
    }

    #[Route('/article/delete/{id}', name: 'article_delete', methods: ['GET','POST'])]
    public function delete(string $id): Response
    {
        $article = $this->articleRepository->find($id);
        if ($article) {
            $this->articleRepository->delete($article);
        }

        return $this->redirectToRoute('article_manage');
    }

    #[Route('/article/{id}', name: 'article_show', methods: ['GET'])]
    public function show(string $id): Response
    {
        $article = $this->articleRepository->find($id);
        if (!$article) {
            throw $this->createNotFoundException('Article non trouvé');
        }

        return $this->render('articles/show.html.twig', [
            'article' => $article
        ]);
    }
}
