<?php
function createUser($username, $password, $name, $profilePic, $email)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO User (username, password, name, profilePic, email) VALUES(:username, :password, :name, :profilePic, :email)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);
        $statement->bindValue(':password', $password);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':profilePic', $profilePic);
        $statement->bindValue(':email', $email);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getUserByUsername($username)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM User WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $result=$statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function updateUser($username, $password, $name, $profilePic, $email)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "UPDATE User SET password = :password, name = :name, profilePic = :profilePic, email = :email WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);
        $statement->bindValue(':password', $password);
        $statement->bindValue(':name', $name);
        $statement->bindValue(':profilePic', $profilePic);
        $statement->bindValue(':email', $email);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteUser($username)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM User WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addRecipeIngredient($recipeTitle, $ingredientName, $amount)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO Contains (recipeTitle, ingredientName, amount) VALUES(:recipeTitle, :ingredientName, :amount)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':ingredientName', $ingredientName);
        $statement->bindValue(':amount', $amount);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getIngredientsByRecipe($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT ingredientName, amount FROM Contains WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByIngredient($ingredientName)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT recipeTitle FROM Contains WHERE ingredientName = :ingredientName";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':ingredientName', $ingredientName);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function updateIngredientAmount($recipeTitle, $ingredientName, $amount)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "UPDATE Contains SET amount=:amount WHERE recipeTitle = :recipeTitle AND ingredientName = :ingredientName";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':ingredientName', $ingredientName);
        $statement->bindValue(':amount', $amount);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteRecipeIngredient($recipeTitle, $ingredientName)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM Contains WHERE recipeTitle = :recipeTitle AND ingredientName = :ingredientName";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':ingredientName', $ingredientName);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addFriend($username1, $username2)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO FriendsWith (username1, username2) VALUES(:username1, :username2)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username1', $username1);
        $statement->bindValue(':username2', $username2);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteFriend($username1, $username2)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM FriendsWith WHERE username1 = :username1 AND username2 = :username2";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username1', $username1);
        $statement->bindValue(':username2', $username2);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addIngredient($ingredientName)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO Ingredient (ingredientName) VALUES(:ingredientName)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':ingredientName', $ingredientName);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteIngredient($ingredientName)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM Ingredient WHERE ingredientName = :ingredientName";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':ingredientName', $ingredientName);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function createRecipe($recipeTitle, $username, $clicks, $photo, $recipeText, $difficultyLevel, $prepTime)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO Recipe (recipeTitle, username, clicks, photo, recipeText, difficultyLevel, prepTime) VALUES(:recipeTitle, :username, :clicks, :photo, :recipeText, :difficultyLevel, :prepTime)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':username', $username);
        $statement->bindValue(':clicks', $clicks);
        $statement->bindValue(':photo', $photo);
        $statement->bindValue(':recipeText', $recipeText);
        $statement->bindValue(':difficultyLevel', $difficultyLevel);
        $statement->bindValue(':prepTime', $prepTime);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function updateRecipe($recipeTitle, $username, $clicks, $photo, $recipeText, $difficultyLevel, $prepTime) //includes username for security purposes
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "UPDATE Recipe SET photo = :photo, recipeText = :recipeText, difficultyLevel = :difficultyLevel, prepTime = :prepTime WHERE recipeTitle = :recipeTitle and username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':username', $username);
        $statement->bindValue(':photo', $photo);
        $statement->bindValue(':recipeText', $recipeText);
        $statement->bindValue(':difficultyLevel', $difficultyLevel);
        $statement->bindValue(':prepTime', $prepTime);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteRecipe($recipeTitle, $username) //includes username for security purposes
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM Recipe WHERE recipeTitle = :recipeTitle AND username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':usename', $username);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByUser($username)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Recipe WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByTitle($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Recipe WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $result=$statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByCuisine($cuisine)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT Recipe.* FROM Recipe JOIN RecipeCuisine USING (recipeTitle) WHERE cuisine = :cuisine";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':cuisine', $cuisine);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByDifficulty($difficultyLevel)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Recipe WHERE difficultyLevel = :difficultyLevel";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':difficultyLevel', $difficultyLevel);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByPrepTimeRange($low, $high)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Recipe WHERE prepTime >= :low AND prepTime <= :high";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':low', $low);
        $statement->bindValue(':high', $high);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function sortRecipesByClicks()
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Recipe ORDER BY clicks DESC";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addCuisine($recipeTitle, $cuisine)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO RecipeCuisine (recipeTitle, cuisine) VALUES(:recipeTitle, :cuisine)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':cuisine', $cuisine);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getCuisine($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT (cuisine) FROM RecipeCuisine WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeTitlesByCuisine($cuisine)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT (recipeTitle) FROM RecipeCuisine WHERE cuisine = :cuisine";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':cuisine', $cuisine);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteCuisine($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM RecipeCuisine WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function updateCuisine($recipeTitle, $cuisine)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "UPDATE RecipeCuisine SET cuisine=:cuisine WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':cuisine', $cuisine);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addKeyword($recipeTitle, $keyword)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO RecipeKeyword (recipeTitle, keyword) VALUES(:recipeTitle, :keyword)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':keyword', $keyword);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteKeyword($recipeTitle, $keyword)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM RecipeKeyword WHERE recipeTitle = :recipeTitle AND keyword = :keyword";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':keyword', $keyword);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipesByKeyword($keyword)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT (recipeTitle) FROM RecipeKeyword WHERE keyword = :keyword";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':keyword', $keyword);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addMealCategory($recipeTitle, $mealCategory)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO RecipeMealCategory (recipeTitle, mealCategory) VALUES(:recipeTitle, :mealCategory)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':mealCategory', $mealCategory);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getMealCategory($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT (mealCategory) FROM RecipeMealCategory WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getRecipeByMealCategory($mealCategory)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT (recipeTitle) FROM RecipeMealCategory WHERE mealCategory = :mealCategory";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':mealCategory', $mealCategory);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteMealCategory($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM RecipeMealCategory WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function updateMealCategory($recipeTitle, $mealCategory)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "UPDATE RecipeMealCategory SET mealCategory=:mealCategory WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':mealCategory', $mealCategory);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function createReview($username, $recipeTitle, $rating, $reviewText)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO Review (username, recipeTitle, rating, reviewText) VALUES(:username, :recipeTitle, :rating, :reviewText)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':username', $username);
        $statement->bindValue(':rating', $rating);
        $statement->bindValue(':reviewText', $reviewText);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteReview($username, $recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM Review WHERE username = :username AND recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function updateReview($username, $recipeTitle, $rating, $reviewText)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "UPDATE Review SET rating = :rating, reviewText = :reviewText WHERE username = :username AND recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':rating', $rating);
        $statement->bindValue(':reviewText', $reviewText);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getReviewsByUser($username)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Review WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getReviewsByRecipe($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT * FROM Review WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function addSave($username, $recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "INSERT INTO Saves (username, recipeTitle) VALUES(:username, :recipeTitle)";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function deleteSave($username, $recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "DELETE FROM Saves WHERE username = :username AND recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $statement->closeCursor(); //release hold to avoid future conflicts and use the same instance of db later
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getSavesByUser($username)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT (recipeTitle) FROM Saves WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $result=$statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getNumSavesByUser($username)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT COUNT(recipeTitle) FROM Saves WHERE username = :username";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':username', $username);

        $statement->execute(); //run the query against the db

        $result=$statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}

function getNumSavesByRecipe($recipeTitle)
{
    global $db; //created in the connect-db file
    //the ":" means there is a template/fill in the blank
    $query = "SELECT COUNT(username) FROM Saves WHERE recipeTitle = :recipeTitle";

    try {
        $statement = $db->prepare($query); //compiles the query with the template
        //fill in the blanks
        $statement->bindValue(':recipeTitle', $recipeTitle);

        $statement->execute(); //run the query against the db

        $result=$statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();
        return $result;
    }
    catch (PDOException $e) {
        throw $e;
    }
    catch (Exception $e) {
        throw $e;
    }
}
