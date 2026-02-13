<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Momen Berharga - Syifa Nur Arifin</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Montserrat:wght@400;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
            padding: 0 10px;
        }
        .gallery-item {
            width: 100%;
            height: 120px; /* Ukuran sedikit lebih besar karena jumlah foto berkurang */
            border: 3px solid white;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .gallery-item:hover { transform: scale(1.05); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        
        .message-box {
            font-family: 'Dancing Script', cursive;
            font-size: 1.1rem;
            color: #ffd1d1;
            min-height: 80px;
            margin-top: 5px;
            padding: 0 15px;
            line-height: 1.4;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="poster">
        <div class="header">
            <p style="font-size: 0.6rem; letter-spacing: 3px; color: #ffb3c1;">OUR GALLERY</p>
            <h2 class="valentine-text" style="font-size: 2rem; margin-top: 5px;">Tap the Photos!</h2>
        </div>
        
        <div class="gallery-grid">
            <div class="gallery-item" onclick="showText('Momen ini akan selalu menjadi bagian favoritku. Saat itu aku sadar bahwa memilikimu adalah anugerah terbesar dalam hidupku.')">
                <img src="foto6.jpg" alt="Momen 6"> </div>
            <div class="gallery-item" onclick="showText('Senyummu di foto ini adalah alasan kenapa aku tidak pernah menyerah. Kamu adalah penyemangat paling tulus untukku.')">
                <img src="foto7.jpg" alt="Momen 7"> </div>
            <div class="gallery-item" onclick="showText('Setiap detik yang kita habiskan bersama terasa sangat berharga karena aku melakukannya bersamamu, Syifa.')">
                <img src="foto8.jpg" alt="Momen 8"> </div>
            <div class="gallery-item" onclick="showText('Terima kasih sudah mau berbagi tawa denganku. Aku berjanji akan terus menciptakan ribuan momen indah lainnya untuk kita.')">
                <img src="foto9.jpg" alt="Momen 9"> </div>
        </div>

        <div id="display-text" class="message-box">
            <i>Klik setiap foto untuk membaca <br> pesan tersembunyi untukmu...</i>
        </div>

        <div class="footer">
            <a href="kenangan.php" class="nav-link">Lanjut Ke Kenangan →</a>
            <p style="font-size:0.5rem; margin-top:15px; opacity: 0.6;">&copy; 2026 | cr tisya putri viana</p>
        </div>
    </div>

    <script>
        function showText(msg) {
            document.getElementById('display-text').innerHTML = msg;
        }
    </script>
    <script src="script.js"></script> </body>
</html>