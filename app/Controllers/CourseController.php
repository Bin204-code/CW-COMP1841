<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CourseRepository;

class CourseController extends Controller
{
    public function index()
    {
        return $this->list();
    }

    public function list()
    {
        $this->requireAdmin();

        $courseRepo = new CourseRepository();
        $this->renderView('course/list', [
            'pageTitle' => 'Manage Meal Courses & Types (Admin)',
            'courses'   => $courseRepo->getAll()
        ]);
    }

    public function create()
    {
        $this->requireAdmin();

        $this->renderView('course/create', [
            'pageTitle' => 'Add New Meal Course'
        ]);
    }

    public function store()
    {
        $this->requireAdmin();
        $this->validateCsrf();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['course_name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if (empty($name)) {
                die("Validation error: Course name is required.");
            }

            $courseRepo = new CourseRepository();
            $courseRepo->create([
                'course_name' => $name,
                'description' => $desc
            ]);

            $_SESSION['flash_success'] = "Meal course created.";
            header('Location: ' . BASE_URL . '/course/list');
            exit();
        }
    }

    public function edit($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        $courseRepo = new CourseRepository();
        $course = $courseRepo->find($id);

        if (!$course) {
            die("Meal course not found.");
        }

        $this->renderView('course/edit', [
            'pageTitle' => 'Edit Course: ' . $course->course_name,
            'course'    => $course
        ]);
    }

    public function update($id)
    {
        $this->requireAdmin();
        $this->validateCsrf();
        $id = (int)$id;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['course_name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if (empty($name)) {
                die("Validation error: Course name is required.");
            }

            $courseRepo = new CourseRepository();
            $courseRepo->update($id, [
                'course_name' => $name,
                'description' => $desc
            ]);

            $_SESSION['flash_success'] = "Meal course updated.";
            header('Location: ' . BASE_URL . '/course/list');
            exit();
        }
    }

    public function delete($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        $courseRepo = new CourseRepository();
        $courseRepo->delete($id);

        $_SESSION['flash_success'] = "Meal course removed.";
        header('Location: ' . BASE_URL . '/course/list');
        exit();
    }
}
