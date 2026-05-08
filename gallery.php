<?php 
include 'koneksi.php'; 

// Logika Upload
if(isset($_POST['upload'])) {
    $nama_file = $_FILES['foto']['name'];
    $tmp_file = $_FILES['foto']['tmp_name'];
    $folder = "img/gallery/";

    if(move_uploaded_file($tmp_file, $folder . $nama_file)) {
        $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
        $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
        
        $query = "INSERT INTO gallery (nama_foto, kategori, deskripsi) VALUES ('$nama_file', '$kategori', '$deskripsi')";
        
        if(mysqli_query($conn, $query)) {
            header("Location: gallery.php?status=success");
            exit(); 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gallery - Freeflow House</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* --- Animation Keyframes --- */
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes pulse { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }

        /* --- Preloader --- */
        .loader-wrapper {
            position: fixed;
            inset: 0;
            background: #0a0a0a;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s;
        }
        .loader-circle {
            width: 60px; height: 60px;
            border: 3px solid transparent;
            border-top: 3px solid #ffe4b3;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }
        .loader-text {
            color: #ffe4b3;
            letter-spacing: 5px;
            font-size: 14px;
            animation: pulse 1.5s ease-in-out infinite;
        }
        .loader-wrapper.fade-out { opacity: 0; visibility: hidden; }

        /* --- Layout --- */
        .gallery-container {
            padding: 40px 5%;
            background: #0f0f0f;
            min-height: 100vh;
        }
        .gallery-title {
            text-align: center;
            color: #ffe4b3;
            font-size: 3rem;
            margin: 20px 0;
            opacity: 0; /* Awalnya sembunyi untuk animasi JS */
            transform: translateY(-20px);
            transition: all 0.8s ease;
        }
        .gallery-title.show { opacity: 1; transform: translateY(0); }

        /* --- Upload Section --- */
        .upload-section {
            max-width: 500px;
            margin: 0 auto 30px auto;
            background: rgba(255, 255, 255, 0.03);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid rgba(255, 228, 179, 0.1);
            backdrop-filter: blur(10px);
        }
        .upload-section h3 { color: #ffe4b3; text-align: center; margin-bottom: 15px; }
        .form-group { display: flex; flex-direction: column; gap: 10px; }
        .form-group input, .form-group textarea {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 8px;
            color: #fff;
        }
        .btn-upload {
            background: #ffe4b3;
            color: #000;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-upload:hover { background: #fff; transform: translateY(-2px); }

        /* --- Gallery Grid --- */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .gallery-item {
            position: relative;
            height: 300px;
            border-radius: 15px;
            overflow: hidden;
            opacity: 0; 
            transform: translateY(30px);
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .gallery-item.show { opacity: 1; transform: translateY(0); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .gallery-item:hover img { transform: scale(1.1); }
        
        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.6);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: 0.4s;
            padding: 20px;
            text-align: center;
        }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-overlay h3 { color: #ffe4b3; margin-bottom: 5px; }
        .gallery-overlay p { color: #fff; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="loader-wrapper">
    <div class="loader">
        <div class="loader-circle"></div>
        <span class="loader-text">FREEFLOW</span>
    </div>
</div>

<div class="gallery-container">
    <a href="index.php" style="color: #ffe4b3; text-decoration: none;">Back to Home</a>
    
    <h1 class="gallery-title">Our Moments</h1>
    
    <div class="upload-section">
        <h3>Share Your Moment</h3>
        <form action="" method="POST" enctype="multipart/form-data" class="form-group">
            <input type="file" name="foto" accept=".webp, .jpg, .jpeg, .png" required>
            <input type="text" name="kategori" placeholder="Category (e.g. Coffee, Bar)" required>
            <textarea name="deskripsi" placeholder="Tell us about this photo..." rows="2" required></textarea>
            <button type="submit" name="upload" class="btn-upload">POST MOMENT</button>
        </form>
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <p style="color: #ffe4b3; text-align: center; margin-top: 10px; font-size: 0.9rem;">
                Moment posted successfully!
            </p>
        <?php endif; ?>
    </div>

    <div class="gallery-grid">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
        if(mysqli_num_rows($query) > 0) {
            $delay = 0.1; 
            while($row = mysqli_fetch_array($query)) {
                $kat = $row['kategori'] ?? 'General';
                $desc = $row['deskripsi'] ?? '';
                $img = $row['nama_foto'] ?? '';
        ?>
            <div class="gallery-item">
                <img src="img/gallery/<?php echo $img; ?>" alt="Freeflow">
                <div class="gallery-overlay">
                    <h3><?php echo $kat; ?></h3>
                    <p><?php echo $desc; ?></p>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<p style='color: #fff; grid-column: 1/-1; text-align: center;'>No photos yet.</p>";
        }
        ?>
    </div>
</div>

<script>
    window.addEventListener('load', () => {
        const loader = document.querySelector('.loader-wrapper');
        const galleryTitle = document.querySelector('.gallery-title');
        const galleryItems = document.querySelectorAll('.gallery-item');

        setTimeout(() => {
            if (loader) loader.classList.add('fade-out');
            if (galleryTitle) galleryTitle.classList.add('show');

            galleryItems.forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('show');
                }, index * 100);
            });
        }, 1000); 
    });
</script>

</body>
</html>