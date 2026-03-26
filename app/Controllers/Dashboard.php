<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    /**
     * Dashboard index
     */
    public function index()
    {
        // Check if user is logged in
        if (!$this->session->has('user_id')) {
            return redirect()->to('/auth/login');
        }

        // Get user data
        $data = [
            'title' => 'Dashboard',
            'user' => [
                'user_id' => $this->session->get('user_id'),
                'username' => $this->session->get('username'),
                'nama_lengkap' => $this->session->get('nama_lengkap'),
                'gelar_depan' => $this->session->get('gelar_depan'),
                'gelar_belakang' => $this->session->get('gelar_belakang'),
                'nip' => $this->session->get('nip'),
                'jabatan_struktural' => $this->session->get('jabatan_struktural'),
                'role_id' => $this->session->get('role_id'),
                'role_name' => $this->session->get('role_name'),
                'role_level' => $this->session->get('role_level'),
                'perangkat_daerah_id' => $this->session->get('perangkat_daerah_id'),
                'nama_perangkat_daerah' => $this->session->get('nama_perangkat_daerah'),
            ],
            'statistics' => $this->getDashboardStatistics()
        ];

        return view('dashboard/index', $data);
    }

    /**
     * Get dashboard statistics based on user role
     */
    private function getDashboardStatistics()
    {
        $db = \Config\Database::connect();
        $userRoleLevel = $this->session->get('role_level');
        $perangkatDaerahId = $this->session->get('perangkat_daerah_id');

        $stats = [];

        // Count jabatan
        $jabatanBuilder = $db->table('jabatan');
        if ($userRoleLevel > 1 && $perangkatDaerahId) {
            $jabatanBuilder->where('perangkat_daerah_id', $perangkatDaerahId);
        }
        $stats['total_jabatan'] = $jabatanBuilder->countAllResults();

        // Count anjab
        $anjabBuilder = $db->table('anjab');
        if ($userRoleLevel > 1 && $perangkatDaerahId) {
            $anjabBuilder->join('jabatan', 'jabatan.id = anjab.jabatan_id')
                        ->where('jabatan.perangkat_daerah_id', $perangkatDaerahId);
        }
        $stats['total_anjab'] = $anjabBuilder->countAllResults();

        // Count abk
        $abkBuilder = $db->table('abk');
        if ($userRoleLevel > 1 && $perangkatDaerahId) {
            $abkBuilder->join('jabatan', 'jabatan.id = abk.jabatan_id')
                      ->where('jabatan.perangkat_daerah_id', $perangkatDaerahId);
        }
        $stats['total_abk'] = $abkBuilder->countAllResults();

        // Count evjab struktural
        $evjabStrukturalBuilder = $db->table('evjab_struktural');
        if ($userRoleLevel > 1 && $perangkatDaerahId) {
            $evjabStrukturalBuilder->join('jabatan', 'jabatan.id = evjab_struktural.jabatan_id')
                                  ->where('jabatan.perangkat_daerah_id', $perangkatDaerahId);
        }
        $stats['total_evjab_struktural'] = $evjabStrukturalBuilder->countAllResults();

        // Count evjab fungsional
        $evjabFungsionalBuilder = $db->table('evjab_fungsional');
        if ($userRoleLevel > 1 && $perangkatDaerahId) {
            $evjabFungsionalBuilder->join('jabatan', 'jabatan.id = evjab_fungsional.jabatan_id')
                                  ->where('jabatan.perangkat_daerah_id', $perangkatDaerahId);
        }
        $stats['total_evjab_fungsional'] = $evjabFungsionalBuilder->countAllResults();

        // Count pegawai
        $pegawaiBuilder = $db->table('pegawai');
        if ($userRoleLevel > 1 && $perangkatDaerahId) {
            $pegawaiBuilder->where('perangkat_daerah_id', $perangkatDaerahId);
        }
        $stats['total_pegawai'] = $pegawaiBuilder->countAllResults();

        // Pending validations (for role level 3)
        if ($userRoleLevel == 3) {
            $pendingBuilder = $db->table('anjab')
                ->where('status_validasi', 'Submitted');
            if ($perangkatDaerahId) {
                $pendingBuilder->join('jabatan', 'jabatan.id = anjab.jabatan_id')
                              ->where('jabatan.perangkat_daerah_id', $perangkatDaerahId);
            }
            $stats['pending_validations'] = $pendingBuilder->countAllResults();
        } else {
            $stats['pending_validations'] = 0;
        }

        return $stats;
    }
}
