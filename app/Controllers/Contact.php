<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function send()
    {
        $rules = [
            'name' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[254]',
            'message' => 'required|max_length[5000]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Please fill in all fields correctly.'
                ]);
        }

        $name = trim((string) $this->request->getPost('name'));
        $senderEmail = trim((string) $this->request->getPost('email'));
        $message = trim((string) $this->request->getPost('message'));

        $email = service('email');

        $email->setFrom(
            'jeremykleincabanban@gmail.com',
            'Portfolio Website'
        );

        $email->setTo('jeremykleincabanban@gmail.com');

        $email->setReplyTo($senderEmail, $name);

        $email->setSubject('New Portfolio Contact Message');

        $email->setMessage(
            "Name: $name\n" .
            "Email: $senderEmail\n\n" .
            "Message:\n$message"
        );

        if ($email->send()) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => "Thank you! I'll get back to you soon."
            ]);
        }

        log_message('error', 'Portfolio email sending failed.');

        return $this->response->setStatusCode(500)
            ->setJSON([
                'status' => 'error',
                'message' => 'Failed to send email. Check SMTP configuration.'
            ]);
    }
}
