<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\RecipeRepository;
use App\Models\UserRepository;
use App\Models\CategoryRepository;
use App\Models\CourseRepository;
use App\Models\ContactMessageRepository;

class DashboardController extends Controller
{
    public function index()
    {
        $this->requireAdmin();

        $recipeRepo  = new RecipeRepository();
        $userRepo    = new UserRepository();
        $catRepo     = new CategoryRepository();
        $courseRepo  = new CourseRepository();
        $contactRepo = new ContactMessageRepository();

        $recentRecipes  = $recipeRepo->getAll(null, null, 'newest');
        $recentMessages = $contactRepo->getAll();

        $this->renderView('dashboard/index', [
            'pageTitle'      => 'Culinary Platform Dashboard (Administrator)',
            'totalRecipes'   => $recipeRepo->countTotal(),
            'totalChefs'     => $userRepo->countTotal(),
            'totalCuisines'  => $catRepo->countTotal(),
            'totalCourses'   => $courseRepo->countTotal(),
            'unreadMessages' => $contactRepo->countUnread(),
            'recentRecipes'  => array_slice($recentRecipes, 0, 5),
            'recentMessages' => array_slice($recentMessages, 0, 5)
        ]);
    }
}
