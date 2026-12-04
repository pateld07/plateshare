<?php

function rows($sql, $params = []) {
    global $db;

    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

// Insert/update/del, return number of affected rows
function change($sql, $params = []) {
    global $db;

    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement->rowCount();
}

// Retrieve recipes for the different cases
function feed($user, $page, $filters) {
    $sql = 'SELECT r.* FROM Recipe r WHERE 1=1';
    $params = [];

    if ($page === 'mine') {
        $sql .= ' AND r.username = ?';
        $params[] = $user;
    }

    if ($page === 'saved') {
        $sql .= ' AND EXISTS (
            SELECT 1 FROM Saves s
            WHERE s.recipeTitle = r.recipeTitle AND s.username = ?
        )';
        $params[] = $user;
    }

    $recipeFilters = [
        'q' => 'r.recipeTitle',
        'difficulty' => 'r.difficultyLevel'
    ];

    foreach ($recipeFilters as $key => $column) {
        $value = $filters[$key] ?? '';
        if ($value !== '') {
            $sql .= " AND $column LIKE ?";
            $params[] = '%' . $value . '%';
        }
    }

    $relatedFilters = [
        'keyword' => ['RecipeKeyword', 'keyword'],
        'cuisine' => ['RecipeCuisine', 'cuisine'],
        'meal' => ['RecipeMealCategory', 'mealCategory'],
        'ingredient' => ['Contains', 'ingredientName']
    ];

    foreach ($relatedFilters as $key => [$table, $column]) {
        $value = $filters[$key] ?? '';
        if ($value !== '') {
            $sql .= " AND EXISTS (
                SELECT 1 FROM $table t
                WHERE t.recipeTitle = r.recipeTitle AND t.$column LIKE ?
            )";
            $params[] = '%' . $value . '%';
        }
    }

    if (($filters['sort'] ?? '') === 'title') {
        $sql .= ' ORDER BY r.recipeTitle';
    } else {
        $sql .= ' ORDER BY r.clicks DESC, r.recipeTitle';
    }

    return rows($sql, $params);
}

function tags($title, $table, $column) {
    $sql = "SELECT $column FROM $table WHERE recipeTitle = ?";
    $results = rows($sql, [$title]);
    return array_column($results, $column);
}

// Make sure current user owns recipe before altering
function owner($title, $user) {
    $recipe = getRecipeByTitle($title);

    if (!$recipe || $recipe['username'] !== $user) {
        throw new DomainException('You can only edit your own recipes.');
    }

    return $recipe;
}

function saveRecipeForm($form, $user, $edit = false) {
    global $db;

    $title = trim($form['recipeTitle'] ?? '');
    $instructions = trim($form['recipeText'] ?? '');
    $difficulty = $form['difficultyLevel'] ?? '';
    $prepTime = filter_var($form['prepTime'] ?? '', FILTER_VALIDATE_INT);
    $photo = trim($form['photo'] ?? '');

    if (
        !$title || !$instructions || strlen($title) > 150 ||
        !in_array($difficulty, ['Easy', 'Medium', 'Hard'], true) ||
        $prepTime === false || $prepTime < 0
    ) {
        throw new DomainException('Enter a title, instructions, difficulty and valid prep time.');
    }

    if ($photo !== '') {
        $validUrl = filter_var($photo, FILTER_VALIDATE_URL);
        $validScheme = in_array(parse_url($photo, PHP_URL_SCHEME), ['http', 'https'], true);

        if (!$validUrl || !$validScheme || strlen($photo) > 255) {
            throw new DomainException('Use a valid HTTP(S) image URL or leave it blank.');
        }
    }

    $ingredients = [];
    $lines = explode("\n", $form['ingredients'] ?? '');

    foreach ($lines as $line) {
        if (trim($line) === '') {
            continue;
        }

        $parts = array_map('trim', explode('|', $line, 2));
        if (
            count($parts) !== 2 || !$parts[0] || !$parts[1] ||
            strlen($parts[0]) > 100 || strlen($parts[1]) > 70
        ) {
            throw new DomainException('Ingredients must use name | amount.');
        }

        [$ingredientName, $amount] = $parts;
        $ingredients[$ingredientName] = $amount;
    }

    if (!$ingredients) {
        throw new DomainException('Add at least one ingredient.');
    }

    $db->beginTransaction();

    try {
        if ($edit) {
            // Lock recipe while updating and verify ownership again
            $lockedRecipes = rows(
                'SELECT * FROM Recipe WHERE recipeTitle = ? FOR UPDATE',
                [$title]
            );

            if (!$lockedRecipes || $lockedRecipes[0]['username'] !== $user) {
                throw new DomainException('Not your recipe.');
            }

            updateRecipe($title, $user, 0, $photo ?: null, $instructions, $difficulty, $prepTime);

            $relatedTables = ['Contains', 'RecipeCuisine', 'RecipeKeyword', 'RecipeMealCategory'];
            foreach ($relatedTables as $table) {
                change("DELETE FROM $table WHERE recipeTitle = ?", [$title]);
            }
        } else {
            createRecipe($title, $user, 0, $photo ?: null, $instructions, $difficulty, $prepTime);
        }

        foreach ($ingredients as $ingredientName => $amount) {
            // No duplicate ingredients
            change(
                'INSERT INTO Ingredient (ingredientName) VALUES (?)
                 ON DUPLICATE KEY UPDATE ingredientName = ingredientName',
                [$ingredientName]
            );
            addRecipeIngredient($title, $ingredientName, $amount);
        }

        $tagFunctions = [
            'cuisine' => 'addCuisine',
            'keyword' => 'addKeyword',
            'meal' => 'addMealCategory'
        ];

        foreach ($tagFunctions as $key => $addTag) {
            $values = array_map('trim', explode(',', $form[$key] ?? ''));
            $values = array_unique(array_filter($values, fn($value) => $value !== ''));

            foreach ($values as $value) {
                $addTag($title, $value);
            }
        }

        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }

    return $title;
}
