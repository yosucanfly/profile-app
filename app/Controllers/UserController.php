<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ─── LIST with Search + Pagination ───────────────────────────────────────

    public function index()
    {
        $keyword = $this->request->getGet('search');

        $query = $this->userModel;

        if ($keyword) {
            $query = $query->like('name', $keyword)
                           ->orLike('email', $keyword);
        }

        $users = $query->paginate(5);
        $pager = $this->userModel->pager;

        // Preserve search query in pagination links
        if ($keyword) {
            $pager->setPath('users', base_url('users?search=' . urlencode($keyword)));
        }

        $total  = $this->userModel->countAllResults(false);
        $page   = (int)($this->request->getGet('page') ?? 1);
        $start  = ($page - 1) * 5 + 1;
        $end    = min($page * 5, $total);

        return view('users/index', [
            'users'   => $users,
            'pager'   => $pager,
            'keyword' => $keyword,
            'total'   => $total,
            'start'   => $start,
            'end'     => $end,
        ]);
    }

    // ─── CREATE FORM ─────────────────────────────────────────────────────────

    public function create()
    {
        return view('users/create');
    }

    // ─── STORE with File Upload ───────────────────────────────────────────────

    public function store()
    {
        // Validation rules (file + fields)
        $rules = [
            'name'   => 'required|min_length[2]|max_length[100]',
            'email'  => 'required|valid_email',
            'avatar' => [
                'label' => 'Avatar',
                'rules' => 'uploaded[avatar]|max_size[avatar,2048]'
                         . '|ext_in[avatar,png,jpg,jpeg,gif]'
                         . '|mime_in[avatar,image/png,image/jpeg,image/gif]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $file    = $this->request->getFile('avatar');
        $newName = $file->getRandomName();

        try {
            // Move to public/uploads (web-accessible for profile pictures)
            $file->move(FCPATH . 'uploads/', $newName);
        } catch (\Exception $e) {
            log_message('error', '[UserController::store] File move failed: ' . $e->getMessage());
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'File upload failed. Please try again.');
        }

        $this->userModel->insert([
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'avatar'     => $newName,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Optionally send a welcome email
        $this->sendWelcomeEmail(
            $this->request->getPost('email'),
            $this->request->getPost('name')
        );

        return redirect()->to(base_url('users'))
                         ->with('success', 'User created successfully!');
    }

    // ─── SHOW single profile ─────────────────────────────────────────────────

    public function show(int $id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User #{$id} not found.");
        }

        return view('users/show', ['user' => $user]);
    }

    // ─── DELETE ──────────────────────────────────────────────────────────────

    public function delete(int $id)
    {
        $user = $this->userModel->find($id);

        if ($user && $user['avatar']) {
            $path = FCPATH . 'uploads/' . $user['avatar'];
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $this->userModel->delete($id);

        return redirect()->to(base_url('users'))
                         ->with('success', 'User deleted successfully.');
    }

    // ─── EMAIL HELPER ────────────────────────────────────────────────────────

    private function sendWelcomeEmail(string $to, string $name): void
    {
        try {
            $email = \Config\Services::email();

            $email->setFrom('no-reply@example.com', 'CI4 Profile App');
            $email->setTo($to);
            $email->setSubject('Welcome to CI4 Profile App!');

            // HTML email using a view template
            $email->setMailType('html');
            $email->setMessage(view('email/welcome', ['name' => $name]));

            if (! $email->send()) {
                log_message('error', '[UserController::sendWelcomeEmail] ' . $email->printDebugger(['headers']));
            }
        } catch (\Exception $e) {
            // Do not break the flow if email fails
            log_message('error', '[UserController::sendWelcomeEmail] ' . $e->getMessage());
        }
    }
}
