<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'password_hash',
        'nip',
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'jabatan_struktural',
        'role_id',
        'perangkat_daerah_id',
        'email',
        'telepon',
        'foto_profile',
        'is_active',
        'last_login',
        'password_reset_token'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'username' => 'required|alpha_numeric|min_length[3]|max_length[100]|is_unique[users.username,id,{id}]',
        'nama_lengkap' => 'required|min_length[3]|max_length[200]',
        'email' => 'permit_empty|valid_email',
        'role_id' => 'required|integer',
    ];

    protected $validationMessages   = [
        'username' => [
            'required' => 'Username wajib diisi',
            'is_unique' => 'Username sudah digunakan'
        ],
        'nama_lengkap' => [
            'required' => 'Nama lengkap wajib diisi'
        ]
    ];

    /**
     * Get user with role and perangkat daerah info
     */
    public function getUserWithDetails($userId)
    {
        return $this->select('users.*, roles.role_name, roles.role_level, perangkat_daerah.nama_pd as nama_perangkat_daerah')
            ->join('roles', 'roles.id = users.role_id')
            ->join('perangkat_daerah', 'perangkat_daerah.id = users.perangkat_daerah_id', 'left')
            ->find($userId);
    }

    /**
     * Find user by username
     */
    public function findByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Hash password
     */
    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Update last login
     */
    public function updateLastLogin($userId)
    {
        return $this->update($userId, ['last_login' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get users by role level
     */
    public function getUsersByRoleLevel($level)
    {
        return $this->join('roles', 'roles.id = users.role_id')
            ->where('roles.role_level', $level)
            ->findAll();
    }

    /**
     * Search users
     */
    public function searchUsers($keyword)
    {
        return $this->groupStart()
            ->like('nama_lengkap', $keyword)
            ->orLike('username', $keyword)
            ->orLike('nip', $keyword)
            ->groupEnd()
            ->findAll();
    }
}
