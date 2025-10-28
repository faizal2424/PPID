<?php

// Mulai ID dari 4 (melanjutkan contoh Anda)
$current_id = 445;

// --- Konfigurasi Data Dummy ---
$daftar_ip = ['180.250.11.23', '103.45.22.11', '202.80.21.90', '114.12.33.44', '127.0.0.1'];
$daftar_ua = [
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36',
    'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:129.0) Gecko/20100101 Firefox/129.0',
    'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36'
];
$daftar_url_frontend = [
    'http://ppid.webpages',
    'http://ppid.webpages/informasi-publik',
    'http://ppid.webpages/informasi-publik/berkala',
    'http://ppid.webpages/informasi-publik/dikecualikan',
    'http://ppid.webpages/permohonan',
    'http://ppid.webpages/kontak',
    'http://ppid.webpages/berita/detail/slug-berita-satu',
    'http://ppid.webpages/berita/detail/slug-berita-dua',
];
$daftar_url_backend = [
    '/site/dashboard',
    '/site/login',
    '/permohonan-informasi',
    '/permohonan-informasi/view/100',
    '/data-master/opd'
];
$daftar_referer = ['', 'https://google.com', 'https://facebook.com', 'http://ppid.webpages/informasi-publik', 'http://ppid.backend/permohonan-informasi'];
// ------------------------------


// Loop untuk setiap hari di bulan Oktober (1 s/d 31)
for ($day = 1; $day <= 31; $day++) {
    
    // Hasilkan jumlah visitor acak untuk hari ini (antara 5 s/d 15)
    $visitor_count = rand(5, 15);
    
    echo "-- Data untuk 2025-10-$day (Total: $visitor_count visitors)\n";

    for ($i = 0; $i < $visitor_count; $i++) {
        
        // Buat timestamp acak untuk hari ini
        $hour = rand(0, 23);
        $minute = rand(0, 59);
        $second = rand(0, 59);
        $day_str = str_pad($day, 2, '0', STR_PAD_LEFT);
        
        // Buat objek Waktu (asumsi visit_time adalah UTC)
        $visit_time_str = "2025-10-$day_str $hour:$minute:$second";
        $visit_time_obj = new DateTime($visit_time_str, new DateTimeZone('UTC'));
        
        // Buat created_at (WIB = UTC+7)
        // Kloning objek agar tidak mengubah visit_time
        $created_at_obj = clone $visit_time_obj;
        $created_at_obj->setTimezone(new DateTimeZone('Asia/Jakarta')); // Atau ->add(new DateInterval('PT7H'))
        
        $visit_time_sql = $visit_time_obj->format('Y-m-d H:i:s');
        $created_at_sql = $created_at_obj->format('Y-m-d H:i:s');

        // Pilih data acak
        $type = (rand(1, 5) == 1) ? 'Backend' : 'Frontend'; // 1 dari 5 adalah 'Backend'
        $ip = $daftar_ip[array_rand($daftar_ip)];
        $ua = $daftar_ua[array_rand($daftar_ua)];
        $referer = $daftar_referer[array_rand($daftar_referer)];
        
        if ($type == 'Backend') {
            $url = $daftar_url_backend[array_rand($daftar_url_backend)];
            // Jika backend, pastikan IP-nya localhost (opsional, tapi lebih realistis)
            if (rand(1,3) > 1) $ip = '127.0.0.1'; 
        } else {
            $url = $daftar_url_frontend[array_rand($daftar_url_frontend)];
        }
        
        // Escape string untuk SQL
        $ip_sql = addslashes($ip);
        $ua_sql = addslashes($ua);
        $url_sql = addslashes($url);
        $referer_sql = addslashes($referer);

        // Cetak perintah SQL
        echo "REPLACE INTO `visitor_stats` (`id`, `type`, `ip_address`, `user_agent`, `url`, `referer`, `visit_time`, `created_at`) VALUES ";
        echo "($current_id, '$type', '$ip_sql', '$ua_sql', '$url_sql', '$referer_sql', '$visit_time_sql', '$created_at_sql');\n";
        
        $current_id++;
    }
    echo "\n"; // Beri spasi antar hari
}

?>
