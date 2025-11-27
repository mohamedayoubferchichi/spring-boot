<?php

namespace App\Repository;

use App\Document\Category;
use App\Service\MongoDBService;
use Doctrine\Common\Collections\ArrayCollection;

class CategoryRepository
{
    private $collection;

    public function __construct(MongoDBService $mongoDBService)
    {
        $this->collection = $mongoDBService->getCollection('categories');
    }

    public function findAll(): array
    {
        $documents = $this->collection->find();
        $categories = [];
        
        foreach ($documents as $document) {
            $categories[] = $this->documentToCategory($document);
        }
        
        return $categories;
    }

    public function find(string $id): ?Category
    {
        $document = $this->collection->findOne(['_id' => $id]);
        
        if (!$document) {
            return null;
        }
        
        return $this->documentToCategory($document);
    }

    public function save(Category $category): void
    {
        $data = [
            'titre' => $category->getTitre()
        ];

        if ($category->getId()) {
            $this->collection->updateOne(
                ['_id' => $category->getId()],
                ['$set' => $data]
            );
        } else {
            $result = $this->collection->insertOne($data);
            $category->setId((string) $result->getInsertedId());
        }
    }

    public function delete(Category $category): void
    {
        if ($category->getId()) {
            $this->collection->deleteOne(['_id' => $category->getId()]);
        }
    }

    private function documentToCategory($document): Category
    {
        $category = new Category();
        $category->setId((string) $document['_id']);
        $category->setTitre($document['titre'] ?? '');
        
        return $category;
    }
}
