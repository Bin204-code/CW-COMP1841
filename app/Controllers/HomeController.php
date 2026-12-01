<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\RecipeRepository;
use App\Models\CategoryRepository;
use App\Models\CourseRepository;
use App\Models\UserRepository;

class HomeController extends Controller
{
    /**
     * Homepage: Recipe feed with filters, search, and sorting
     */
    public function index()
    {
        $recipeRepo   = new RecipeRepository();
        $categoryRepo = new CategoryRepository();
        $courseRepo   = new CourseRepository();

        $searchQuery = trim($_GET['q'] ?? '');
        $categoryId  = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : null;
        $courseId    = isset($_GET['course']) && is_numeric($_GET['course']) ? (int)$_GET['course'] : null;
        $sort        = trim($_GET['sort'] ?? 'newest');

        if (!empty($searchQuery)) {
            $recipes = $recipeRepo->search($searchQuery);
        } else {
            $recipes = $recipeRepo->getAll($categoryId, $courseId, $sort);
        }

        $categories = $categoryRepo->getAll();
        $courses    = $courseRepo->getAll();

        $this->renderView('home/index', [
            'pageTitle'       => 'Greenwich Gourmet Hub — Discover & Share Culinary Recipes',
            'recipes'         => $recipes,
            'categories'      => $categories,
            'courses'         => $courses,
            'selectedCat'     => $categoryId,
            'selectedCourse'  => $courseId,
            'selectedSort'    => $sort,
            'searchQuery'     => $searchQuery,
            'totalRecipes'    => $recipeRepo->countTotal()
        ]);
    }

    /**
     * Community Chefs Directory
     */
    public function chefs()
    {
        $userRepo = new UserRepository();
        $chefs    = $userRepo->getAll();

        $this->renderView('home/chefs', [
            'pageTitle' => 'Meet Our Culinary Community Chefs',
            'chefs'     => $chefs
        ]);
    }

    /**
     * About Platform
     */
    public function about()
    {
        $this->renderView('home/about', [
            'pageTitle' => 'About Greenwich Gourmet Hub'
        ]);
    }

    /**
     * WCAG 2.2 Level AA Accessibility Statement (Equality Act 2010)
     */
    public function accessibility()
    {
        $this->renderView('home/accessibility', [
            'pageTitle' => 'Website Accessibility Statement (WCAG 2.2 AA)'
        ]);
    }

    /**
     * UK GDPR & Data Protection Act 2018 Policy
     */
    public function privacy()
    {
        $this->renderView('home/privacy', [
            'pageTitle' => 'Privacy Notice & UK GDPR Compliance'
        ]);
    }
}
