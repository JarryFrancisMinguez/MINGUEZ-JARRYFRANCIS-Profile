<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // 4.1 show() — Display Profile
    public function show()
    {
        $userId = session()->get('id'); // Adjusted to match your session key
        $user = $this->userModel->find($userId);

        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Session expired or user not found.');
        }

        return view('profile/show', ['user' => $user]);
    }

    // 4.2 edit() — Show Edit Form
    public function edit()
    {
        $userId = session()->get('id');
        $user = $this->userModel->find($userId);

        return view('profile/edit', ['user' => $user]);
    }

    // 4.3 update() — Process Form Submission
    public function update()
    {
        $userId = session()->get('id');
        $user = $this->userModel->find($userId);

        // 1. Validation Rules
        $rules = [
            'name'         => 'required|min_length[3]',
            'email'        => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'student_id'   => 'required',
            'course'       => 'required',
            'year_level'   => 'required|numeric|greater_than_equal_to[1]|less_than_equal_to[5]',
            'section'      => 'required',
            'phone'        => 'required',
            'address'      => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // 2. Prepare Data
        $updateData = [
            'name'        => $this->request->getPost('name'),
            'email'       => $this->request->getPost('email'),
            'student_id'  => $this->request->getPost('student_id'),
            'course'      => $this->request->getPost('course'),
            'year_level'  => $this->request->getPost('year_level'),
            'section'     => $this->request->getPost('section'),
            'phone'       => $this->request->getPost('phone'),
            'address'     => $this->request->getPost('address'),
        ];

        // 3. Handle Image Upload
        $file = $this->request->getFile('profile_image');

        if ($file->isValid() && !$file->hasMoved()) {
            // Validate Image
            $imgRules = [
                'profile_image' => 'is_image[profile_image]|mime_in[profile_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[profile_image,2048]'
            ];

            if (!$this->validate($imgRules)) {
                return redirect()->back()->withInput()->with('error', 'Invalid image file.');
            }

            // Delete old image if it's not the default
            if ($user['profile_image'] !== 'default.png' && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])) {
                unlink(FCPATH . 'uploads/profiles/' . $user['profile_image']);
            }

            // Generate unique name and move
            $newName = 'avatar_' . $userId . '_' . time() . '.' . $file->getExtension();
            $file->move(FCPATH . 'uploads/profiles/', $newName);
            
            $updateData['profile_image'] = $newName;
        }

        // 4. Update Database
        if ($this->userModel->updateProfile($userId, $updateData)) {
            // Update session data so navbar reflects changes immediately
            session()->set([
                'name'  => $updateData['name'],
                'email' => $updateData['email']
            ]);

            return redirect()->to('/profile')->with('success', 'Profile updated successfully.');
        }

        return redirect()->back()->with('error', 'Failed to update profile.');
    }
}