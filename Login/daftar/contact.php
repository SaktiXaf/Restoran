<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - MakanYuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Material+Icons&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: #f7f7f7 url('assets/bck.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            min-height: 100vh;
        }
        .contact-container {
            background: rgba(255,255,255,0.97);
            max-width: 800px;
            margin: 60px auto 0 auto;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(79,209,197,0.13), 0 1.5px 8px rgba(44,62,80,0.08);
            padding: 32px 24px 24px 24px;
            position: relative;
            display: flex;
            flex-direction: row;
            gap: 32px;
        }
        h2 {
            text-align: left;
            color: #2d3748;
            font-family: 'Montserrat', Arial, sans-serif;
            font-weight: 700;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 2.1em;
        }
        .contact-info {
            flex: 1;
            align-self: flex-start;
            margin-bottom: 22px;
            color: #2d3748;
            font-size: 1em;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .contact-info p {
            font-size: 1.18em;
        }
        .contact-info ul {
            list-style: none;
            padding-left: 0;
        }
        .contact-info li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1em;
        }
        .contact-info a {
            color: #319795;
            text-decoration: none;
        }
        .contact-info a:hover {
            text-decoration: underline;
        }
        .contact-form {
            flex: 1;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .contact-form label {
            font-weight: 600;
            color: #319795;
            display: block;
            margin-bottom: 6px;
        }
        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 10px;
            border-radius: 7px;
            border: 1.5px solid #e2e8f0;
            margin-bottom: 14px;
            font-size: 1em;
            box-sizing: border-box;
            transition: box-shadow 0.2s, border-color 0.2s;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .contact-form input:focus, .contact-form textarea:focus {
            box-shadow: 0 0 0 4px rgba(79,209,197,0.18);
            border-color: #4fd1c5;
            outline: none;
        }
        .contact-form button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #4fd1c5 0%, #38b2ac 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            font-family: 'Montserrat', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .contact-form button:hover {
            background: linear-gradient(90deg, #38b2ac 0%, #319795 100%);
        }
        .contact-footer {
            text-align: center;
            color: #888;
            font-size: 0.98em;
            margin-top: 18px;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        @media (max-width: 900px) {
            .contact-container {
                flex-direction: column;
                max-width: 98vw;
                gap: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <div class="contact-info">
            <h2><i class="fas fa-headset"></i> Kontak Kami</h2>
            <p>Jika Anda memiliki pertanyaan, kritik, saran, atau ingin bekerja sama dengan <b>maemyuk.</b>, silakan hubungi kami melalui form di bawah ini atau kontak berikut:</p>
            <ul>
                <li><i class="fas fa-envelope"></i> <a href="mailto:support@makanyuk.com">support@makanyuk.com</a></li>
                <li><i class="fas fa-phone"></i> <a href="tel:+6281234567890">+62 812-3456-7890</a></li>
                <li><i class="fas fa-map-marker-alt"></i> Alamat: Jl. Kuliner No. 88, Jakarta</li>
            </ul>
        </div>
        <form class="contact-form" onsubmit="event.preventDefault(); alert('Pesan Anda telah dikirim! Terima kasih.'); this.reset();">
            <label for="name"><i class="fas fa-user"></i> Nama</label>
            <input type="text" id="name" name="name" required>
            <label for="email"><i class="fas fa-envelope"></i> Email</label>
            <input type="email" id="email" name="email" required>
            <label for="message"><i class="fas fa-comment-dots"></i> Pesan</label>
            <textarea id="message" name="message" rows="4" required></textarea>
            <button type="submit"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
        </form>
    </div>
    <div class="contact-footer">&copy; 2025 MakanYuk Restaurant. All rights reserved.</div>
</body>
</html>
