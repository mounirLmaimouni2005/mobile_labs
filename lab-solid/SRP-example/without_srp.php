<?php

class CategoryManager
{
    private $file;

    public function __construct($file)
    {
        $this->file = $file;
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

        // 2. Read JSON file
        $categories = json_decode(
            file_get_contents($this->file),
            true
        );

        // 3. Check duplicate name
        foreach ($categories as $category) {
            if (strtolower($category['nom']) === strtolower($nom)) {
                throw new Exception("Category already exists");
            }
        }

        // 4. Generate ID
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

        // 5. Save JSON file
        $categories[] = $newCategory;

        file_put_contents(
            $this->file,
            json_encode($categories)
        );

        return $newCategory;
    }
}
