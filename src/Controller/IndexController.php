<?php

namespace App\Controller;

use App\Entity\CategorySearch;
use App\Entity\PriceSearch;
use App\Entity\PropertySearch;
use App\Form\CategorySearchType;
use App\Form\PriceSearchType;
use App\Form\PropertySearchType;
use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class IndexController extends AbstractController
{
    private ArticleRepository $articleRepository;

    public function __construct(ArticleRepository $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    /**
     * @Route("/", name="article_list")
     */
    #[Route('/', name: 'article_list')]
    public function home(Request $request): Response
    {
        $propertySearch = new PropertySearch();
        $form = $this->createForm(PropertySearchType::class, $propertySearch);
        $form->handleRequest($request);
        
        // Initially empty array, displays articles only when user clicks search
        $articles = [];
        
        if ($form->isSubmitted() && $form->isValid()) {
            $nom = $propertySearch->getNom();
            
            if ($nom != "" && $nom !== null) {
                // If article name is provided, show all articles with this name
                $articles = $this->articleRepository->findBy(['nom' => $nom]);
            } else {
                // If no name is provided, show all articles
                $articles = $this->articleRepository->findAll();
            }
        }
        
        return $this->render('articles/index.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles
        ]);
    }

    /**
     * @Route("/art_cat/", name="article_par_cat")
     */
    #[Route('/art_cat/', name: 'article_par_cat', methods: ['GET', 'POST'])]
    public function articlesParCategorie(Request $request): Response
    {
        $categorySearch = new CategorySearch();
        $form = $this->createForm(CategorySearchType::class, $categorySearch);
        $form->handleRequest($request);
        
        $articles = [];
        
        if ($form->isSubmitted() && $form->isValid()) {
            $category = $categorySearch->getCategory();
            
            if ($category !== null) {
                $articles = $this->articleRepository->findByCategoryId($category->getId());
            } else {
                $articles = $this->articleRepository->findAll();
            }
        }
        
        return $this->render('articles/articlesParCategorie.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles
        ]);
    }

    /**
     * @Route("/art_prix/", name="article_par_prix")
     */
    #[Route('/art_prix/', name: 'article_par_prix', methods: ['GET', 'POST'])]
    public function articlesParPrix(Request $request): Response
    {
        $priceSearch = new PriceSearch();
        $form = $this->createForm(PriceSearchType::class, $priceSearch);
        $form->handleRequest($request);
        
        $articles = [];
        
        if ($form->isSubmitted() && $form->isValid()) {
            $minPrice = $priceSearch->getMinPrice();
            $maxPrice = $priceSearch->getMaxPrice();
            
            if ($minPrice !== null && $maxPrice !== null) {
                $articles = $this->articleRepository->findByPriceRange($minPrice, $maxPrice);
            } else {
                $articles = $this->articleRepository->findAll();
            }
        }
        
        return $this->render('articles/articlesParPrix.html.twig', [
            'form' => $form->createView(),
            'articles' => $articles
        ]);
    }
}
