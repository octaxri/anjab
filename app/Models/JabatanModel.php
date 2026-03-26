<?php

namespace App\Models;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    protected $table            = 'jabatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'perangkat_daerah_id',
        'unit_kerja_id',
        'kode_jabatan',
        'nama_jabatan',
        'jenis_jabatan',
        'kategori_jabatan',
        'kelas_jabatan',
        'nilai_jabatan',
        'eselon_level',
        'status_jabatan',
        'deskripsi_tugas',
        'referensi_permen',
        'created_by',
        'approved_by',
        'is_approved'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get jabatan with related data
     */
    public function getJabatanWithDetails($jabatanId)
    {
        return $this->select('jabatan.*, perangkat_daerah.nama_pd, unit_kerja.nama_unit, users.nama_lengkap as created_by_name')
            ->join('perangkat_daerah', 'perangkat_daerah.id = jabatan.perangkat_daerah_id')
            ->join('unit_kerja', 'unit_kerja.id = jabatan.unit_kerja_id', 'left')
            ->join('users', 'users.id = jabatan.created_by', 'left')
            ->find($jabatanId);
    }

    /**
     * Get jabatan by perangkat daerah
     */
    public function getByPerangkatDaerah($perangkatDaerahId)
    {
        return $this->where('perangkat_daerah_id', $perangkatDaerahId)->findAll();
    }

    /**
     * Search jabatan
     */
    public function searchJabatan($keyword, $perangkatDaerahId = null)
    {
        $builder = $this->groupStart()
            ->like('nama_jabatan', $keyword)
            ->orLike('kode_jabatan', $keyword)
            ->groupEnd();
        
        if ($perangkatDaerahId) {
            $builder->where('perangkat_daerah_id', $perangkatDaerahId);
        }
        
        return $builder->findAll();
    }

    /**
     * Get jabatan statistics
     */
    public function getStatistics($perangkatDaerahId = null)
    {
        $builder = $this->select('jenis_jabatan, COUNT(*) as jumlah')
            ->groupBy('jenis_jabatan');
        
        if ($perangkatDaerahId) {
            $builder->where('perangkat_daerah_id', $perangkatDaerahId);
        }
        
        return $builder->get()->getResultArray();
    }

    /**
     * Approve jabatan
     */
    public function approveJabatan($jabatanId, $userId)
    {
        return $this->update($jabatanId, [
            'is_approved' => true,
            'approved_by' => $userId
        ]);
    }
}
