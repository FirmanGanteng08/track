<?php
// File: track.php di server Anda
date_default_timezone_set('Asia/Jakarta');

// Tangkap data
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$timestamp = date('Y-m-d H:i:s');
$referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'Direct';
$request_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// Data untuk disimpan
$data = "========== TRACKING LOG ==========\n";
$data .= "Timestamp: " . $timestamp . "\n";
$data .= "IP Address: " . $ip_address . "\n";
$data .= "User Agent: " . $user_agent . "\n";
$data .= "Referrer URL: " . $referrer . "\n";
$data .= "Requested URL: " . $request_url . "\n";
$data .= "=================================\n\n";

// Simpan ke file log
file_put_contents('ip_logs.txt', $data, FILE_APPEND);

// Dapatkan info lokasi dari IP (menggunakan API eksternal)
function getIpInfo($ip) {
    // Gunakan ip-api.com (gratis, rate limited)
    $url = "http://ip-api.com/json/{$ip}?fields=status,message,country,regionName,city,isp,org,as,query";
    $response = @file_get_contents($url);
    return $response ? json_decode($response, true) : ['status' => 'fail'];
}

$ip_info = getIpInfo($ip_address);

// Tampilkan halaman pengalihan yang tidak mencurigakan
?>
<!DOCTYPE html>
<html>
<head>
    <title>Redirecting...</title>
    <meta http-equiv="refresh" content="2;url=https://www.google.com">
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .loader { border: 5px solid #f3f3f3; border-top: 5px solid #3498db; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <h2>Halaman Sedang Dialihkan...</h2>
    <div class="loader"></div>
    <p>Anda akan diarahkan ke Google dalam beberapa detik.</p>
    
    <!-- Data tersimpan dan bisa dilihat di ip_logs.txt -->
</body>
</html>
<?php
// Tambahkan info lokasi ke log jika berhasil
if($ip_info['status'] == 'success') {
    $geo_data = "\n[GEO INFO FROM IP-API]\n";
    $geo_data .= "Country: " . $ip_info['country'] . "\n";
    $geo_data .= "Region: " . $ip_info['regionName'] . "\n";
    $geo_data .= "City: " . $ip_info['city'] . "\n";
    $geo_data .= "ISP: " . $ip_info['isp'] . "\n";
    $geo_data .= "Organization: " . $ip_info['org'] . "\n";
    file_put_contents('ip_logs.txt', $geo_data, FILE_APPEND);
}
?>