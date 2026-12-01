<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryRepository;

class CategoryController extends Controller
{
    public function index()
    {
        return $this->list();
    }

    public function list()
    {
        $this->requireAdmin();

        $catRepo = new CategoryRepository();
        $this->renderView('category/list', [
            'pageTitle'  => 'Manage Cuisines & Categories (Admin)',
            'categories' => $catRepo->getAll()
        ]);
    }

    public function create()
    {
        $this->requireAdmin();

        $this->renderView('category/create', [
            'pageTitle' => 'Create New Cuisine Category'
        ]);
    }

    public function store()
    {
        $this->requireAdmin();
        $this->validateCsrf();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $badgeColor  = trim($_POST['badge_color'] ?? 'primary');

            if (empty($name)) {
                die("Validation error: Cuisine name is required.");
            }

            $catRepo = new CategoryRepository();
            $catRepo->create([
                'name'        => $name,
                'description' => $description,
                'badge_color' => $badgeColor
            ]);

            $_SESSION['flash_success'] = "Cuisine category created successfully.";
            header('Location: ' . BASE_URL . '/category/list');
            exit();
        }
    }

    public function edit($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        $catRepo  = new CategoryRepository();
        $category = $catRepo->find($id);

        if (!$category) {
            die("Category not found.");
        }

        $this->renderView('category/edit', [
            'pageTitle' => 'Edit Cuisine: ' . $category->name,
            'category'  => $category
        ]);
    }

    public function update($id)
    {
        $this->requireAdmin();
        $this->validateCsrf();
        $id = (int)$id;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $badgeColor  = trim($_POST['badge_color'] ?? 'primary');

            if (empty($name)) {
                die("Validation error: Cuisine name is required.");
            }

            $catRepo = new CategoryRepository();
            $catRepo->update($id, [
                'name'        => $name,
                'description' => $description,
                'badge_color' => $badgeColor
            ]);

            $_SESSION['flash_success'] = "Cuisine updated successfully.";
            header('Location: ' . BASE_URL . '/category/list');
            exit();
        }
    }

    public function delete($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        $catRepo = new CategoryRepository();
        $catRepo->delete($id);

        $_SESSION['flash_success'] = "Cuisine removed.";
        header('Location: ' . BASE_URL . '/category/list');
        exit();
    }
}
