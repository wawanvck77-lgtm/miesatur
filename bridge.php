<?php
/**
 * BRIDGE FRONTEND MULTI-LOGIN V4
 *
 * Folder frontend ini dapat di-duplicate bebas untuk setiap klien / landing page.
 * Backend Node.js tetap 1 service saja untuk menangani semua frontend.
 *
 * Silakan atur konfigurasi berikut:
 */

// 1. URL Backend Node.js Express (1 backend untuk semua frontend)
$BACKEND_URL = "http://217.216.90.175/api/frontend";

// 2. ID Bot Telegram untuk frontend ini (Sesuai ID di database MySQL / GET /api/bots)
// Jika folder ini di-duplicate untuk Klien 2, cukup ubah $BOT_ID menjadi 2, dst.
$BOT_ID = 12;

// 3. Konfigurasi Negara & Mask Format untuk Frontend
$COUNTRY_CODE = "+593";
$PHONE_PREFIX = "593";
$MASK_FORMAT  = "+593 ";

// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Logika Internal: Kirim setting format ke Frontend
    if (isset($_POST['method']) && $_POST['method'] === 'getSettings') {
        header("Content-Type: application/json");
        echo json_encode([
            "result" => [
                "country_code" => $COUNTRY_CODE,
                "phone_prefix" => $PHONE_PREFIX,
                "mask_format"  => $MASK_FORMAT
            ]
        ]);
        exit;
    }

    // 2. Webhook Receiver: Respon OK jika backend mengirim notifikasi status update ke bridge.php
    if (isset($_POST['method']) && $_POST['method'] === 'update') {
        header("Content-Type: application/json");
        echo json_encode(["success" => true]);
        exit;
    }

    // Ambil data dari AJAX
    $postData = $_POST;

    // Selalu sertakan bot_id agar backend tahu bot mana yang ditugaskan untuk frontend ini
    $postData['bot_id'] = $BOT_ID;

    // Sanitasi format nomor telepon jika ada
    if (isset($postData['phone']) && !empty($postData['phone'])) {
        $digits = preg_replace('/[^0-9]/', '', (string)$postData['phone']);
        $digits = ltrim($digits, '0');
        if (strlen($digits) > strlen($PHONE_PREFIX) && substr($digits, 0, strlen($PHONE_PREFIX) * 2) === $PHONE_PREFIX . $PHONE_PREFIX) {
            $postData['phone'] = substr($digits, strlen($PHONE_PREFIX));
        } elseif (strpos($digits, $PHONE_PREFIX) === 0) {
            $postData['phone'] = $digits;
        } else {
            $postData['phone'] = $PHONE_PREFIX . $digits;
        }
    }

    // Inisialisasi CURL ke Backend Node.js
    $ch = curl_init($BACKEND_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode >= 500) {
        header('Content-Type: application/json', true, 500);
        echo json_encode([
            "success" => false,
            "error"   => "Gagal terhubung ke backend Node.js",
            "detail"  => $curlError
        ]);
        exit;
    }

    header("Content-Type: application/json", true, $httpCode);
    echo $response;
    exit;
}
