<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helper;
use App\Models\UserRepository;
use App\Models\RecipeRepository;

class UserController extends Controller
{
    public function index()
    {
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/user/list');
        } elseif (isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/user/profile/' . $_SESSION['user']['id']);
        } else {
            header('Location: ' . BASE_URL . '/user/login');
        }
        exit();
    }

    /**
     * Render Login View
     */
    public function login()
    {
        if (!empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL);
            exit();
        }
        $this->renderView('user/login', ['pageTitle' => 'Chef & Member Login — Greenwich Gourmet Hub']);
    }

    /**
     * Process Login Authentication
     */
    public function loginPost()
    {
        $this->validateCsrf();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/user/login');
            exit();
        }

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $_SESSION['flash_error'] = "Both email and password are required.";
            header('Location: ' . BASE_URL . '/user/login');
            exit();
        }

        $userRepo = new UserRepository();
        $user = $userRepo->findByEmail($email);

        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user'] = [
                'id'            => $user->id,
                'full_name'     => $user->full_name,
                'user_name'     => $user->user_name,
                'email'         => $user->email,
                'profile_image' => $user->profile_image,
                'chef_title'    => $user->chef_title,
                'role'          => $user->role
            ];
            $_SESSION['flash_success'] = "Welcome back, Chef " . $user->full_name . "!";
            header('Location: ' . BASE_URL);
            exit();
        } else {
            $_SESSION['flash_error'] = "Invalid credentials. Please verify your email and password.";
            header('Location: ' . BASE_URL . '/user/login');
            exit();
        }
    }

    /**
     * Account Log Out
     */
    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
        session_start();
        $_SESSION['flash_success'] = "You have been logged out successfully.";
        header('Location: ' . BASE_URL);
        exit();
    }

    /**
     * Render Registration Form
     */
    public function register()
    {
        if (!empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL);
            exit();
        }
        $this->renderView('user/register', ['pageTitle' => 'Join Culinary Community — Register']);
    }

    /**
     * Process New User Registration (Defect D2 pre-check handled)
     */
    public function storeRegister()
    {
        $this->validateCsrf();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/user/register');
            exit();
        }

        $fullName   = trim($_POST['full_name'] ?? '');
        $username   = trim($_POST['user_name'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $password   = trim($_POST['password'] ?? '');
        $confirmPw  = trim($_POST['confirm_password'] ?? '');
        $chefTitle  = trim($_POST['chef_title'] ?? 'Culinary Enthusiast');
        $phone      = trim($_POST['phone'] ?? '');
        $bio        = trim($_POST['bio'] ?? '');

        if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
            die("Validation error: Name, username, email, and password are required.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Validation error: Invalid email address format.");
        }

        if ($password !== $confirmPw) {
            die("Validation error: Passwords do not match.");
        }

        if (strlen($password) < 6) {
            die("Validation error: Password must be at least 6 characters in length.");
        }

        $userRepo = new UserRepository();

        // Check if email already registered
        if ($userRepo->findByEmail($email)) {
            die("<div style='font-family:sans-serif;margin:40px auto;max-width:600px;padding:20px;border-left:5px solid #dc3545;background:#f8d7da;'>
                <h3>Registration Error</h3>
                <p>The email address <b>" . Helper::escape($email) . "</b> is already registered.</p>
                <a href='javascript:history.back()'>&larr; Go Back</a>
            </div>");
        }

        // Check if username already exists (Defect D2 fix)
        if ($userRepo->findByUsername($username)) {
            die("<div style='font-family:sans-serif;margin:40px auto;max-width:600px;padding:20px;border-left:5px solid #dc3545;background:#f8d7da;'>
                <h3>Registration Error</h3>
                <p>The username <b>@" . Helper::escape($username) . "</b> is already taken. Please choose another one.</p>
                <a href='javascript:history.back()'>&larr; Go Back</a>
            </div>");
        }

        // Handle avatar upload
        $avatarFilename = 'chef_default.png';
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = Helper::uploadImage($_FILES['profile_image'], UPLOAD_DIR_CHEFS);
            if ($uploadResult['success']) {
                $avatarFilename = $uploadResult['filename'];
            }
        }

        $newUserId = $userRepo->create([
            'full_name'     => $fullName,
            'user_name'     => $username,
            'email'         => $email,
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'profile_image' => $avatarFilename,
            'chef_title'    => $chefTitle,
            'phone'         => $phone,
            'bio'           => $bio,
            'role'          => 'chef'
        ]);

        if ($newUserId > 0) {
            // Log user in automatically
            $_SESSION['user'] = [
                'id'            => $newUserId,
                'full_name'     => $fullName,
                'user_name'     => $username,
                'email'         => $email,
                'profile_image' => $avatarFilename,
                'chef_title'    => $chefTitle,
                'role'          => 'chef'
            ];
            $_SESSION['flash_success'] = "Welcome to Greenwich Gourmet Hub! Your chef profile is ready.";
            header('Location: ' . BASE_URL);
            exit();
        } else {
            die("Server error: Could not complete registration.");
        }
    }

    /**
     * Chef Profile View
     */
    public function profile($id)
    {
        $id = (int)$id;
        $userRepo   = new UserRepository();
        $recipeRepo = new RecipeRepository();

        $chef = $userRepo->find($id);
        if (!$chef) {
            die("Chef not found.");
        }

        $recipes = $recipeRepo->getByChef($id);

        $this->renderView('user/profile', [
            'pageTitle' => $chef->full_name . ' — Chef Profile',
            'chef'      => $chef,
            'recipes'   => $recipes
        ]);
    }

    /**
     * Admin: List Users / Authors
     */
    public function list()
    {
        $this->requireAdmin();

        $userRepo = new UserRepository();
        $users    = $userRepo->getAll();

        $this->renderView('user/list', [
            'pageTitle' => 'Manage Platform Chefs & Users (Admin)',
            'users'     => $users
        ]);
    }

    /**
     * Admin: Delete User
     */
    public function delete($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        // Prevent admin from deleting themselves
        if ((int)$_SESSION['user']['id'] === $id) {
            die("Operation blocked: You cannot delete your own administrator account.");
        }

        $userRepo = new UserRepository();
        $userRepo->delete($id);

        $_SESSION['flash_success'] = "User account removed.";
        header('Location: ' . BASE_URL . '/user/list');
        exit();
    }
}
