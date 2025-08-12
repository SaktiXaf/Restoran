<?php
// Mulai session
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Menu Spesial</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
    body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    background-image: url('assets/pattern.jpg'); /* Ganti dengan path gambar Anda */
    background-size: cover; /* Pastikan gambar memenuhi seluruh layar */
    background-position: center; /* Posisikan gambar di tengah */
    background-repeat: no-repeat; /* Jangan ulangi gambar */
    color: #333;
    margin: 0;
    padding: 0;
    overflow: hidden; /* Hilangkan scroll jika tidak diperlukan */
}

.promo-container {
    width: 100vw; /* Gunakan seluruh lebar viewport */
    height: 100vh; /* Gunakan seluruh tinggi viewport */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: white;
}

.section-title {
    font-size: 32px; /* Perbesar ukuran font */
    font-weight: bold;
    margin-bottom: 16px;
    color: #00AA13;
    text-align: center;
}

.image-slider {
    position: relative;
    width: 100%; /* Gunakan seluruh lebar */
    height: calc(100vh - 80px); /* Sisakan ruang untuk judul */
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(255, 253, 253, 0.1);
}

.slides {
    display: flex;
    transition: transform 0.5s ease-in-out;
    width: 100%; /* Pastikan lebar slider sesuai */
    height: 100%; /* Gunakan seluruh tinggi slider */
}

.slides img {
    width: 100%;
    height: 100%;
    object-fit: contain; /* Gambar akan menyesuaikan ukuran tanpa memotong */
    flex-shrink: 0;
    background-color: #000; /* Tambahkan latar belakang hitam untuk area kosong */
}

/* Tombol navigasi */
.prev-btn, .next-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    font-size: 18px;
    cursor: pointer;
    z-index: 10;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: background-color 0.3s ease;
}

.prev-btn:hover, .next-btn:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

.prev-btn {
    left: 10px; /* Posisi tombol kiri */
}

.next-btn {
    right: 10px; /* Posisi tombol kanan */
}

.back-btn {
    position: absolute;
    top: 20px;
    left: 20px;
    background-color: #00AA13;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-btn:hover {
    background-color: #007b0c;
    transform: scale(1.05);
}
    </style>
</head>
<body>
<div class="promo-container">
    <button class="back-btn" onclick="window.location.href='home.php'">Kembali ke Home</button> <!-- Tombol kembali -->
    <div class="section-title">Promo Menu Spesial</div>
    <div class="image-slider">
        <button class="prev-btn">&lt;</button> <!-- Tombol sebelumnya -->
        <div class="slides">
            <img src="assets/promo_1.png" alt="Promo 1">
            <img src="assets/promo_2.png" alt="Promo 2">
            <img src="assets/promo_3.png" alt="Promo 3">
            <img src="assets/promo_4.png" alt="Promo 4">
        </div>
        <button class="next-btn">&gt;</button> <!-- Tombol berikutnya -->
    </div>
</div>
    <script>
       const slides = document.querySelector('.slides');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
let index = 0; // Indeks gambar saat ini
const totalSlides = slides.children.length; // Total jumlah gambar

// Fungsi untuk menampilkan slide berdasarkan indeks
function showSlide(index) {
    slides.style.transform = `translateX(-${index * 100}%)`;
}

// Fungsi untuk menampilkan slide berikutnya
function showNextSlide() {
    index++;
    if (index >= totalSlides) { // Jika sudah di slide terakhir, kembali ke awal
        index = 0;
    }
    showSlide(index);
}

// Fungsi untuk menampilkan slide sebelumnya
function showPrevSlide() {
    index--;
    if (index < 0) { // Jika sudah di slide pertama, kembali ke slide terakhir
        index = totalSlides - 1;
    }
    showSlide(index);
}

// Event listener untuk tombol "Next"
nextBtn.addEventListener('click', showNextSlide);

// Event listener untuk tombol "Previous"
prevBtn.addEventListener('click', showPrevSlide);

// Fungsi untuk memulai slider otomatis
function startSlider() {
    setInterval(showNextSlide, 5000); // Ganti gambar setiap 5 detik
}

// Jalankan slider otomatis
startSlider();
    </script>
</body>
</html>