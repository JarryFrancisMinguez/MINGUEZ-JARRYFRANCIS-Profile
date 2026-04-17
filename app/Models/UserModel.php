<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    
    // Part A: Expanded allowed fields to support student profile data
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
        'profile_image',
        'created_at'
    ];

    protected $useTimestamps    = false;

    /**
     * Part B: Custom method to update student profile
     * * @param int $userId The ID of the logged-in user
     * @param array $data The validated data from the form
     * @return bool
     */
    public function updateProfile(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }
}