<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class ProfileController extends BaseController
{
    // 1. Display Profile 
    public function show()
    {
        $userModel = new UserModel();
        $sessionUser = session()->get('user');

        if (!$sessionUser) {
            return redirect()->to('/login');
        }

        $userId = $sessionUser['id'];
        $user = $userModel->find($userId); // Fetch fresh data from DB

        if (!$user) {
            session()->destroy();
            return redirect()->to('/login');
        }

        return view('profile/show', ['user' => $user]); 
    }

    // 2. Show Edit Form
    public function edit()
    {
        $userModel = new UserModel();
        $userId = session()->get('user')['id']; 
        $user = $userModel->find($userId); 

        return view('profile/edit', ['user' => $user]); 
    }

    // 3. Process the Update
    public function update()
    {
        

        $userModel = new UserModel();
        $userId = session()->get('user')['id']; 
        $user = $userModel->find($userId);

        // Validation Rules
        $rules = [
            'name'   => 'required|min_length[3]',
            'email'  => "required|valid_email",
            'phone'  => 'required',
            'course' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors()); 
        }

        // Prepare data to save - keys must match $allowedFields in UserModel
        $updateData = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'student_id' => $this->request->getPost('student_id'),
            'course'     => $this->request->getPost('course'),
            'year_level' => $this->request->getPost('year_level'),
            'section'    => $this->request->getPost('section'),
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
        ];

        // Handle Image Upload 
        $file = $this->request->getFile('profile_pic'); 
        
        if ($file && $file->isValid() && !$file->hasMoved()) { 
            // 1. Remove old image from folder to save space
            if (!empty($user['profile_pic']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_pic'])) {
                unlink(FCPATH . 'uploads/profiles/' . $user['profile_pic']); 
            }

            // 2. Move new image
            $newName = $file->getRandomName(); 
            $file->move(FCPATH . 'uploads/profiles/', $newName); 
            
            // 3. Add to the data array
            $updateData['profile_pic'] = $newName; 
        }

        // Save to Database
        if ($userModel->update($userId, $updateData)) {
            
            // Sync the Session so the navbar name updates immediately
            $sessionData = session()->get('user');
            $sessionData['name'] = $updateData['name'];
            // If image changed, update session too
            if(isset($updateData['profile_pic'])) {
                $sessionData['profile_pic'] = $updateData['profile_pic'];
            }
            session()->set('user', $sessionData);

            return redirect()->to('/profile')->with('success', 'Profile updated successfully!'); 
        } else {
            return redirect()->back()->with('error', 'Database update failed.');
        }
    }
}