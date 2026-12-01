<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helper;
use App\Models\ContactMessageRepository;

class ContactController extends Controller
{
    public function index()
    {
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            return $this->list();
        }
        return $this->create();
    }

    /**
     * Render Contact Form
     */
    public function create()
    {
        $this->renderView('contact/create', [
            'pageTitle' => 'Contact Culinary Administrator — Greenwich Gourmet Hub'
        ]);
    }

    /**
     * Store Contact Message
     */
    public function store()
    {
        $this->validateCsrf();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/contact/create');
            exit();
        }

        $senderName  = trim($_POST['sender_name'] ?? '');
        $senderEmail = trim($_POST['sender_email'] ?? '');
        $subject     = trim($_POST['subject'] ?? '');
        $message     = trim($_POST['message'] ?? '');
        $gdprConsent = !empty($_POST['gdpr_consent']);

        if (empty($senderName) || empty($senderEmail) || empty($subject) || empty($message)) {
            die("Validation error: All form fields are required.");
        }

        if (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
            die("Validation error: Invalid email address format.");
        }

        if (!$gdprConsent) {
            die("Validation error: You must agree to the privacy statement and consent to data storage per UK GDPR.");
        }

        $contactRepo = new ContactMessageRepository();
        $saved = $contactRepo->create([
            'sender_name'  => $senderName,
            'sender_email' => $senderEmail,
            'subject'      => $subject,
            'message'      => $message
        ]);

        if ($saved) {
            $_SESSION['flash_success'] = "Thank you! Your message has been safely logged. A platform administrator will reply shortly.";
            header('Location: ' . BASE_URL . '/contact/create');
            exit();
        } else {
            die("Server error: Could not log your inquiry.");
        }
    }

    /**
     * Admin: List Messages
     */
    public function list()
    {
        $this->requireAdmin();

        $contactRepo = new ContactMessageRepository();
        $this->renderView('contact/list', [
            'pageTitle' => 'Administrator Inquiry Inbox',
            'messages'  => $contactRepo->getAll()
        ]);
    }

    /**
     * Admin: View Single Message & Mark As Read
     */
    public function show($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        $contactRepo = new ContactMessageRepository();
        $message     = $contactRepo->find($id);

        if (!$message) {
            die("Message not found.");
        }

        $contactRepo->markAsRead($id);

        $this->renderView('contact/details', [
            'pageTitle' => 'Inquiry: ' . $message->subject,
            'message'   => $message
        ]);
    }

    /**
     * Admin: Delete Message
     */
    public function delete($id)
    {
        $this->requireAdmin();
        $id = (int)$id;

        $contactRepo = new ContactMessageRepository();
        $contactRepo->delete($id);

        $_SESSION['flash_success'] = "Inquiry deleted.";
        header('Location: ' . BASE_URL . '/contact/list');
        exit();
    }
}
