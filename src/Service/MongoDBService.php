<?php

namespace App\Service;

class MongoDBService
{
    private string $dataDir;

    public function __construct(string $mongodbUrl = '', string $mongodbDb = '')
    {
        $this->dataDir = __DIR__ . '/../../var/json_db';

        if (!is_dir($this->dataDir)) {
            @mkdir($this->dataDir, 0777, true);
        }
    }

    public function getCollection(string $collectionName)
    {
        return new JsonCollection($this->dataDir, $collectionName);
    }
}

class JsonCollection
{
    private string $filePath;
    private array $documents;

    public function __construct(string $dataDir, string $name)
    {
        $this->filePath = rtrim($dataDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $name . '.json';

        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([]));
        }

        $this->load();
    }

    private function load(): void
    {
        $json = file_get_contents($this->filePath);
        $data = json_decode($json, true);
        $this->documents = is_array($data) ? $data : [];
    }

    private function persist(): void
    {
        file_put_contents($this->filePath, json_encode($this->documents, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function find(array $criteria = [])
    {
        $results = [];

        foreach ($this->documents as $doc) {
            if ($this->matches($doc, $criteria)) {
                $results[] = $doc;
            }
        }

        return new JsonCursor($results);
    }

    public function findOne(array $criteria)
    {
        foreach ($this->documents as $doc) {
            if ($this->matches($doc, $criteria)) {
                return $doc;
            }
        }

        return null;
    }

    public function insertOne(array $data)
    {
        $id = uniqid('', true);
        $data['_id'] = $id;
        $this->documents[] = $data;
        $this->persist();

        return new class($id) {
            private $id;
            public function __construct($id) { $this->id = $id; }
            public function getInsertedId() { return $this->id; }
        };
    }

    public function updateOne(array $filter, array $update): void
    {
        foreach ($this->documents as $i => $doc) {
            if ($this->matches($doc, $filter)) {
                if (isset($update['$set']) && is_array($update['$set'])) {
                    $this->documents[$i] = array_merge($doc, $update['$set']);
                }
                $this->persist();
                return;
            }
        }
    }

    public function deleteOne(array $filter): void
    {
        foreach ($this->documents as $i => $doc) {
            if ($this->matches($doc, $filter)) {
                array_splice($this->documents, $i, 1);
                $this->persist();
                return;
            }
        }
    }

    private function matches(array $doc, array $criteria): bool
    {
        if (empty($criteria)) {
            return true;
        }

        foreach ($criteria as $key => $value) {
            if ($key === 'prix' && is_array($value)) {
                $gte = $value['$gte'] ?? null;
                $lte = $value['$lte'] ?? null;
                $val = $doc['prix'] ?? null;
                if ($val === null) return false;
                if ($gte !== null && $val < $gte) return false;
                if ($lte !== null && $val > $lte) return false;
                continue;
            }

            if (!array_key_exists($key, $doc) || $doc[$key] !== $value) {
                return false;
            }
        }

        return true;
    }
}

class JsonCursor implements \IteratorAggregate
{
    private array $docs;

    public function __construct(array $docs)
    {
        $this->docs = $docs;
    }

    public function limit(int $n)
    {
        $this->docs = array_slice($this->docs, 0, $n);
        return $this;
    }

    public function getIterator()
    {
        return new \ArrayIterator($this->docs);
    }
}
