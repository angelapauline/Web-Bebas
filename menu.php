<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | FreeFlow</title>
    <link rel="stylesheet" href="style.css"> <!-- kalau kamu pakai file CSS -->
    <style>
        body {
            margin: 0;
            background: #111;
            color: #fff;
            font-family: Poppins, sans-serif;
            padding: 40px;
        }

        h1 {
            text-align: center;
            font-size: 48px;
            margin-bottom: 40px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            padding: 20px;
        }

        .menu-item {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .menu-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .menu-item h3 {
            margin-top: 15px;
        }
    </style>
</head>
<body>
        <a href="index.php" class="floating-back">⟵</a>
    <h1>Our Menu</h1>

    <div class="menu-grid">
        <div class="menu-item">
            <img src="https://thumbs.dreamstime.com/b/glass-ice-americano-coffee-black-background-beans-ai-generated-277949386.jpg" alt="">
            <h3 class="coffee-name">Black Thunder</h3>
            <p class="coffee-desc">Basic americano bold, jernih, dan refined.</p>
            <p>Rp 20.000</p>
        </div>

        <div class="menu-item">
            <img src="https://png.pngtree.com/thumb_back/fh260/background/20230524/pngtree-an-iced-coffee-with-chips-on-a-black-background-image_2678822.jpg" alt="">
            <h3 class="coffee-name">Latte</h3>
            <p class="coffee-desc">Espresso aromatik dan susu dingin yang lembut, manis dan creamy  </p>
            <p>Rp 25.000</p>
        </div>

        <div class="menu-item">
            <img src="https://img.freepik.com/premium-photo/close-up-coffee-cup-against-black-background_1048944-4604898.jpg?semt=ais_hybrid&w=740&q=80" alt="">
            <h3 class="coffee-name">Irish</h3>
            <p class="coffee-desc">Black Hunter perpaduan krim lembut, smooth and cozy.</p>
            <p>Rp 27.000</p>
        </div>

        <div class="menu-item">
            <img src="https://img.freepik.com/premium-photo/iced-caramel-coffee-with-whipped-cream-coffee-beans-black-background_934652-3394.jpg" alt="">
            <h3 class="coffee-name">Honey Caramel</h3>
            <p class="coffee-desc">Rasa manis dari spesial latte dengan kombinasi madu dan karamel.</p>
            <p>Rp 28.000</p>
        </div>


        <div class="menu-item">
            <img src="https://as2.ftcdn.net/jpg/02/48/96/47/1000_F_248964790_sAJrfmOHMGC7AtWOelAIGJcSAu6X3thl.jpg" alt="">
            <h3 class="coffee-name">Ivory Milk</h3>
            <p class="coffee-desc">Creamy dari susu yang balance dengan espresso pilihan.</p>
            <p>Rp 26.000</p>
        </div>

        <div class="menu-item">
            <img src="https://www.shutterstock.com/image-photo/iced-coffee-cream-on-black-600nw-2470148255.jpg" alt="">
            <h3 class="coffee-name">White in Black</h3>
            <p class="coffee-desc">Kolaborasi pahit americano dan susu yang silky.</p>
            <p>Rp 25.000</p>
        </div>

        <div class="menu-item">
            <img src="https://img.freepik.com/premium-photo/iced-coffee-with-whipped-cream-caramel-topping-black-background_934652-2881.jpg?w=360" alt="">
            <h3 class="coffee-name">Midnight Cocoa</h3>
            <p class="coffee-desc">Kopi pekat dengan cokelat lembut memberikan rasa manis pahit yang seimbang.</p>
            <p>Rp 28.000</p>
        </div>

        <div class="menu-item">
            <img src="https://static.vecteezy.com/system/resources/previews/002/186/935/large_2x/iced-coffee-with-milk-on-the-table-on-dark-background-free-photo.jpg" alt="">
            <h3 class="coffee-name">Deep Choco</h3>
            <p class="coffee-desc">Kolaborasi pahit americano dan cocoa yang silky.</p>
            <p>Rp 28.000</p>
        </div>

        <div class="menu-item">
            <img src="https://img.freepik.com/premium-photo/glass-iced-coffee-with-black-background_107062-3731.jpg" alt="">
            <h3 class="coffee-name">Aren Coffee</h3>
            <p class="coffee-desc">Kopi hitam pilihan dipadu manis aren dengan rasa penuh aroma khas tropis.</p>
            <p>Rp 27.000</p>
        </div>

        <div class="menu-item">
            <img src="https://www.shutterstock.com/shutterstock/videos/1068771494/thumb/6.jpg?ip=x480" alt="">
            <h3 class="coffee-name">Freeflow Coffee</h3>
            <p class="coffee-desc">Kopi khas freeflow, segar manis pahit yang belum pernah kamu temui.</p>
            <p>Rp 30.000</p>
        </div>

        <div class="menu-item">
            <img src="https://st5.depositphotos.com/1007248/72668/i/450/depositphotos_726682262-stock-photo-black-coffee-ice-black-background.jpg" alt="">
            <h3 class="coffee-name">BitterSweet</h3>
            <p class= "coffee-desc"> Black hunter dengan gula pilihan kami sensasi pahit-manis yang sempurna.</p>
            <p>Rp 26.000</p>
        </div>

        <div class="menu-item">
            <img src="https://img.pikbest.com/photo/20250427/coffee-pouring-into-glass-with-milk-swirling-texture-dark-background-studio-shot_11687569.jpg!f305cw" alt="">
            <h3 class="coffee-name">Rum Coffe</h3>
            <p class= "coffee-desc"> Kopi penuh karakter dengan aroma rum yang menggoda. </p>
</p>
            <p>Rp 28.000</p>
        </div>









        <!-- Tambah menu lain sesuka kamu -->
    </div>

</body>
</html>
