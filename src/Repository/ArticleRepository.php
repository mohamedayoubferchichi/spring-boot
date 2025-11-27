<?php

namespace App\Repository;

use App\Document\Article;
use App\Document\Category;
use App\Service\MongoDBService;

class ArticleRepository
{
    private $collection;
    private CategoryRepository $categoryRepository;

    public function __construct(MongoDBService $mongoDBService, CategoryRepository $categoryRepository)
    {
        $this->collection = $mongoDBService->getCollection('articles');
        $this->categoryRepository = $categoryRepository;
    }

    public function findAll(): array
    {
        $documents = $this->collection->find();
        $articles = [];
        
        foreach ($documents as $document) {
            $articles[] = $this->documentToArticle($document);
        }
        
        return $articles;
    }

    public function findBy(array $criteria): array
    {
        $documents = $this->collection->find($criteria);
        $articles = [];
        
        foreach ($documents as $document) {
            $articles[] = $this->documentToArticle($document);
        }
        
        return $articles;
    }

    public function findByPriceRange(int $minValue, int $maxValue): array
    {
        $documents = $this->collection->find([
            'prix' => [
                '$gte' => $minValue,
                '$lte' => $maxValue
            ]
        ])->limit(10);
        
        $articles = [];
        foreach ($documents as $document) {
            $articles[] = $this->documentToArticle($document);
        }
        
        return $articles;
    }

    public function findByCategoryId(string $categoryId): array
    {
        $documents = $this->collection->find(['category_id' => $categoryId]);
        $articles = [];
        
        foreach ($documents as $document) {
            $articles[] = $this->documentToArticle($document);
        }
        
        return $articles;
    }

    public function find(string $id): ?Article
    {
        $document = $this->collection->findOne(['_id' => $id]);
        
        if (!$document) {
            return null;
        }
        
        return $this->documentToArticle($document);
    }

    public function save(Article $article): void
    {
        $data = [
            'nom' => $article->getNom(),
            'prix' => $article->getPrix(),
            'category_id' => $article->getCategory()?->getId()
        ];

        if ($article->getId()) {
            $this->collection->updateOne(
                ['_id' => $article->getId()],
                ['$set' => $data]
            );
        } else {
            $result = $this->collection->insertOne($data);
            $article->setId((string) $result->getInsertedId());
        }
    }

    public function delete(Article $article): void
    {
        if ($article->getId()) {
            $this->collection->deleteOne(['_id' => $article->getId()]);
        }
    }

    private function documentToArticle($document): Article
    {
        $article = new Article();
        $article->setId((string) $document['_id']);
        $article->setNom($document['nom'] ?? '');
        $article->setPrix($document['prix'] ?? 0);
        
        if (isset($document['category_id'])) {
            $category = $this->categoryRepository->find($document['category_id']);
            $article->setCategory($category);
        }
        
        return $article;
    }
}
