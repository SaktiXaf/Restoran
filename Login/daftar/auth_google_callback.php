<?php
require_once 'vendor/autoload.php';

session_start();

$client = new Google_Client();
$client->setClientId('YOUR_GOOGLE_CLIENT_ID');
$client->setClientSecret('YOUR_GOOGLE_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/makanyuk/Login/daftar/auth_google_callback.php');

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    $oauth = new Google_Service_Oauth2($client);
    $userInfo = $oauth->userinfo->get();

    // Simpan data pengguna ke database
    $email = $userInfo->email;
    $name = $userInfo->name;

    // Lakukan pengecekan apakah pengguna sudah terdaftar
    $conn = new mysqli('localhost', 'root', '', 'maemyuk');
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM pengguna WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Pengguna sudah terdaftar, login
        $_SESSION['user_email'] = $email;
        header('Location: home.php');
    } else {
        // Pengguna belum terdaftar, simpan ke database
        $stmt = $conn->prepare("INSERT INTO pengguna (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();

        $_SESSION['user_email'] = $email;
        header('Location: home.php');
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>