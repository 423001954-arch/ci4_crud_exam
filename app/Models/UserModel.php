<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    
    // These are the only columns CI4 is allowed to write to [cite: 47, 51]
    protected $allowedFields    = [
        'name', 
        'email', 
        'password', 
        'student_id', 
        'course', 
        'year_level', 
        'section', 
        'phone', 
        'address', 
        'profile_pic'
    ];

    protected $useTimestamps    = true;

    /**
     * Custom wrapper for updating profile data [cite: 53, 54]
     */
    public function updateProfile(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }
}