<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helper;
use App\Models\RecipeRepository;
use App\Models\CategoryRepository;
use App\Models\CourseRepository;
use App\Models\UserRepository;

class RecipeController extends Controller
{
    /**
     * Fallback to home feed
     */
    public function index()
    {
        header('Location: ' . BASE_URL);
        exit();
    }

    /**
     * READ: Single Recipe Detail View
     */
    public function show($id)
    {
        $id = (int)$id;
        $recipeRepo = new RecipeRepository();
        $recipe = $recipeRepo->find($id);

        if (!$recipe) {
            die("<div style='font-family:sans-serif;margin:40px auto;max-width:600px;padding:20px;border-left:5px solid #dc3545;background:#f8d7da;'>
                <h3>404 Recipe Not Found</h3>
                <p>The culinary recipe you requested does not exist or has been removed.</p>
                <a href='" . BASE_URL . "'>&larr; Return to Recipe Hub</a>
            </div>");
        }

        $chef     = $recipe->chef();
        $category = $recipe->category();
        $course   = $recipe->course();

        $relatedRecipes = [];
        if (!empty($recipe->category_id)) {
            $relatedRecipes = $recipeRepo->getRelated((int)$recipe->category_id, $id, 3);
        }
        if (empty($relatedRecipes)) {
            $relatedRecipes = $recipeRepo->getRecentExcluding($id, 3);
        }

        $this->renderView('recipe/show', [
            'pageTitle'      => $recipe->title . ' — Greenwich Gourmet Hub',
            'recipe'         => $recipe,
            'chef'           => $chef,
            'category'       => $category,
            'course'         => $course,
            'relatedRecipes' => $relatedRecipes
        ]);
    }

    /**
     * CREATE: Form to add a new recipe (Requires Auth)
     */
    public function create()
    {
        $this->requireAuth();

        $categoryRepo = new CategoryRepository();
        $courseRepo   = new CourseRepository();
        $userRepo     = new UserRepository();

        $this->renderView('recipe/create', [
            'pageTitle'  => 'Share a New Recipe — Greenwich Gourmet Hub',
            'categories' => $categoryRepo->getAll(),
            'courses'    => $courseRepo->getAll(),
            'users'      => $userRepo->getAll() // Available for admin to reassign author if desired
        ]);
    }

    /**
     * STORE: Process recipe creation
     */
    public function store()
    {
        $this->requireAuth();
        $this->validateCsrf();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/recipe/create');
            exit();
        }

        $userId = (int)$_SESSION['user']['id'];
        // Admin can select another chef
        if (($_SESSION['user']['role'] ?? '') === 'admin' && !empty($_POST['user_id'])) {
            $userId = (int)$_POST['user_id'];
        }

        $title        = trim($_POST['title'] ?? '');
        $summary      = trim($_POST['summary'] ?? '');
        $ingredients  = trim($_POST['ingredients'] ?? '');
        $instructions = trim($_POST['instructions'] ?? '');
        $categoryId   = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $courseId     = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
        $prepTime     = (int)($_POST['prep_time'] ?? 15);
        $cookTime     = (int)($_POST['cook_time'] ?? 30);
        $servings     = (int)($_POST['servings'] ?? 4);
        $difficulty   = trim($_POST['difficulty'] ?? 'Easy');

        // Validation
        if (empty($title) || empty($summary) || empty($ingredients) || empty($instructions)) {
            die("Validation error: Title, summary, ingredients, and instructions are required.");
        }

        // Image Upload
        $imageFilename = null;
        if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = Helper::uploadImage($_FILES['dish_image'], UPLOAD_DIR_RECIPES);
            if ($uploadResult['success']) {
                $imageFilename = $uploadResult['filename'];
            } else {
                die("Image upload error: " . Helper::escape($uploadResult['error']));
            }
        }

        $data = [
            'user_id'      => $userId,
            'category_id'  => $categoryId,
            'course_id'    => $courseId,
            'title'        => $title,
            'summary'      => $summary,
            'ingredients'  => $ingredients,
            'instructions' => $instructions,
            'prep_time'    => $prepTime,
            'cook_time'    => $cookTime,
            'servings'     => $servings,
            'difficulty'   => in_array($difficulty, ['Easy', 'Medium', 'Hard']) ? $difficulty : 'Easy',
            'image_path'   => $imageFilename
        ];

        $recipeRepo = new RecipeRepository();
        $newId = $recipeRepo->create($data);

        if ($newId > 0) {
            $_SESSION['flash_success'] = "Recipe published successfully!";
            header('Location: ' . BASE_URL . '/recipe/show/' . $newId);
            exit();
        } else {
            die("Database error: Could not save the recipe.");
        }
    }

    /**
     * EDIT: Form to update an existing recipe
     */
    public function edit($id)
    {
        $this->requireAuth();
        $id = (int)$id;

        $recipeRepo = new RecipeRepository();
        $recipe = $recipeRepo->find($id);

        if (!$recipe) {
            die("Recipe not found.");
        }

        // Authorization Guard: Author or Admin
        if ((int)$_SESSION['user']['id'] !== (int)$recipe->user_id && ($_SESSION['user']['role'] ?? '') !== 'admin') {
            die("Access Denied: You do not have permission to modify this recipe.");
        }

        $categoryRepo = new CategoryRepository();
        $courseRepo   = new CourseRepository();
        $userRepo     = new UserRepository();

        $this->renderView('recipe/edit', [
            'pageTitle'  => 'Edit Recipe: ' . $recipe->title,
            'recipe'     => $recipe,
            'categories' => $categoryRepo->getAll(),
            'courses'    => $courseRepo->getAll(),
            'users'      => $userRepo->getAll()
        ]);
    }

    /**
     * UPDATE: Process recipe updates
     */
    public function update($id)
    {
        $this->requireAuth();
        $this->validateCsrf();
        $id = (int)$id;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/recipe/edit/' . $id);
            exit();
        }

        $recipeRepo = new RecipeRepository();
        $recipe = $recipeRepo->find($id);

        if (!$recipe) {
            die("Recipe not found.");
        }

        // Authorization Guard
        if ((int)$_SESSION['user']['id'] !== (int)$recipe->user_id && ($_SESSION['user']['role'] ?? '') !== 'admin') {
            die("Access Denied: You do not have permission to edit this recipe.");
        }

        $title        = trim($_POST['title'] ?? '');
        $summary      = trim($_POST['summary'] ?? '');
        $ingredients  = trim($_POST['ingredients'] ?? '');
        $instructions = trim($_POST['instructions'] ?? '');
        $categoryId   = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $courseId     = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
        $prepTime     = (int)($_POST['prep_time'] ?? 15);
        $cookTime     = (int)($_POST['cook_time'] ?? 30);
        $servings     = (int)($_POST['servings'] ?? 4);
        $difficulty   = trim($_POST['difficulty'] ?? 'Easy');

        if (empty($title) || empty($summary) || empty($ingredients) || empty($instructions)) {
            die("Validation error: Required fields cannot be empty.");
        }

        // Handle image replacement if a new image was uploaded
        $imageFilename = $recipe->image_path;
        if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = Helper::uploadImage($_FILES['dish_image'], UPLOAD_DIR_RECIPES);
            if ($uploadResult['success']) {
                // Delete previous image file from disk
                if (!empty($recipe->image_path)) {
                    Helper::deleteFileSafely(UPLOAD_DIR_RECIPES . $recipe->image_path);
                }
                $imageFilename = $uploadResult['filename'];
            } else {
                die("Image upload error: " . Helper::escape($uploadResult['error']));
            }
        }

        $data = [
            'category_id'  => $categoryId,
            'course_id'    => $courseId,
            'title'        => $title,
            'summary'      => $summary,
            'ingredients'  => $ingredients,
            'instructions' => $instructions,
            'prep_time'    => $prepTime,
            'cook_time'    => $cookTime,
            'servings'     => $servings,
            'difficulty'   => in_array($difficulty, ['Easy', 'Medium', 'Hard']) ? $difficulty : 'Easy',
            'image_path'   => $imageFilename
        ];

        $updated = $recipeRepo->update($id, $data);

        if ($updated) {
            $_SESSION['flash_success'] = "Recipe updated successfully!";
            header('Location: ' . BASE_URL . '/recipe/show/' . $id);
            exit();
        } else {
            die("Database error: Could not update the recipe.");
        }
    }

    /**
     * DELETE: Delete recipe and associated image file
     */
    public function delete($id)
    {
        $this->requireAuth();
        $id = (int)$id;

        $recipeRepo = new RecipeRepository();
        $recipe = $recipeRepo->find($id);

        if (!$recipe) {
            die("Recipe not found.");
        }

        // Authorization Guard
        if ((int)$_SESSION['user']['id'] !== (int)$recipe->user_id && ($_SESSION['user']['role'] ?? '') !== 'admin') {
            die("Access Denied: You do not have permission to delete this recipe.");
        }

        // Delete image file from disk if present
        if (!empty($recipe->image_path)) {
            Helper::deleteFileSafely(UPLOAD_DIR_RECIPES . $recipe->image_path);
        }

        $deleted = $recipeRepo->delete($id);

        if ($deleted) {
            $_SESSION['flash_success'] = "Recipe deleted successfully.";
            header('Location: ' . BASE_URL);
            exit();
        } else {
            die("Database error: Could not delete the recipe.");
        }
    }
}
