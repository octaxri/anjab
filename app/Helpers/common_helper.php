<?php

if (!function_exists('active_menu')) {
    function active_menu($menu) {
        $uri = service('request')->getUri()->getPath();
        if (strpos($uri, $menu) !== false) {
            return 'active';
        }
        return '';
    }
}

if (!function_exists('tanggal_indonesia')) {
    function tanggal_indonesia($tanggal, $format = 'l, d F Y') {
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $pekan = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $date = date_create($tanggal);
        return $pekan[date_format($date, 'l')] . ', ' . date_format($date, 'd') . ' ' . $bulan[date_format($date, 'n')] . ' ' . date_format($date, 'Y');
    }
}

if (!function_exists('format_angka')) {
    function format_angka($angka, $desimal = 2) {
        return number_format($angka, $desimal, ',', '.');
    }
}

if (!function_exists('konversi_kelas_jabatan')) {
    function konversi_kelas_jabatan($total_nilai) {
        $kelas = [[0, 499, 1], [500, 749, 2], [750, 999, 3], [1000, 1249, 4], [1250, 1499, 5], [1500, 1749, 6], [1750, 1999, 7], [2000, 2249, 8], [2250, 2499, 9], [2500, 2749, 10], [2750, 2999, 11], [3000, 3249, 12], [3250, 3499, 13], [3500, 3749, 14], [3750, 9999, 15]];
        foreach ($kelas as $k) {
            if ($total_nilai >= $k[0] && $total_nilai <= $k[1]) return $k[2];
        }
        return 1;
    }
}

if (!function_exists('status_badge')) {
    function status_badge($status) {
        $badges = ['Draft' => 'secondary', 'Submitted' => 'warning', 'Validated' => 'success', 'Rejected' => 'danger', 'Aktif' => 'success', 'Non-Aktif' => 'danger'];
        $color = $badges[$status] ?? 'info';
        return '<span class="badge bg-' . $color . '">' . $status . '</span>';
    }
}
