<?php

// read and write
class JsonStorage
{
    private $file;

    public function __construct($file)
    {
        $this->file = $file;
    }

    public function read()
    {
        $content = file_get_contents($this->file);

        return json_decode($content, true) ?? [];
    }

    public function write($data)
    {
        file_put_contents(
            $this->file,
            json_encode($data, JSON_PRETTY_PRINT)
        );
    }
}




//handle with data 


class CategoryDAO
{
    private $storage;

    public function __construct(JsonStorage $storage)
    {
        $this->storage = $storage;
    }

    public function getAll()
    {
        return $this->storage->read();
    }

    public function saveAll($categories)
    {
        $this->storage->write($categories);
    }
}






//logique 

class CategoryService
{
    private $categoryDAO;

    public function __construct(CategoryDAO $categoryDAO)
    {
        $this->categoryDAO = $categoryDAO;
    }

    public function addCategory($nom, $colour, $incon)
    {
        // 1. Validation
        if (
            trim($nom) === '' ||
            trim($colour) === '' ||
            trim($incon) === ''
        ) {
            throw new Exception("All fields are required");
        }

        $categories = $this->categoryDAO->getAll();

        // 2. Check duplicate
        foreach ($categories as $category) {
            if (strtolower($category['nom']) === strtolower($nom)) {
                throw new Exception("Category already exists");
            }
        }

        // 3. Generate ID
        $maxId = 0;

        foreach ($categories as $category) {
            $maxId = max($maxId, $category['id']);
        }

        $newCategory = [
            'id' => $maxId + 1,
            'nom' => $nom,
            'colour' => $colour,
            'incon' => $incon
        ];

        // 4. Save category
        $categories[] = $newCategory;

        $this->categoryDAO->saveAll($categories);

        return $newCategory;
    }
}







//usage 
$storage = new JsonStorage('data/data.json');

$dao = new CategoryDAO($storage);

$service = new CategoryService($dao);

$category = $service->addCategory(
    'Sport',
    'Blue',
    'football'
);