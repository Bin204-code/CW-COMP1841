<?php
namespace App\Models;

class ContactMessage
{
    public $id;
    public $sender_name;
    public $sender_email;
    public $subject;
    public $message;
    public $is_read;
    public $created_at;

    public function __construct(array $data = [])
    {
        $this->id           = $data['id']           ?? null;
        $this->sender_name  = $data['sender_name']  ?? null;
        $this->sender_email = $data['sender_email'] ?? null;
        $this->subject      = $data['subject']      ?? null;
        $this->message      = $data['message']      ?? null;
        $this->is_read      = (int)($data['is_read'] ?? 0);
        $this->created_at   = $data['created_at']   ?? null;
    }
}
