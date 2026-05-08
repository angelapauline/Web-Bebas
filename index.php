<?php include 'koneksi.php'; ?>

<?php
// Ambil data untuk grafik
$stats_query = mysqli_query($conn, "SELECT * FROM stats");
$labels = [];
$values = [];

while ($data = mysqli_fetch_array($stats_query)) {
    $labels[] = $data['label'];
    $values[] = $data['nilai'];
}
?>

<?php
include 'koneksi.php'; // Pastikan koneksi database sudah ada

if (isset($_POST['kirim_review'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $rating = $_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);

    $query = "INSERT INTO reviews (nama, rating, komentar) VALUES ('$nama', '$rating', '$komentar')";
    
    if (mysqli_query($conn, $query)) {
        // REDIRECT setelah sukses agar data tidak terkirim ulang saat refresh
        header("Location: index.php?status=success#contact");
        exit(); // Wajib pakai exit setelah header
    } else {
        $status = "Gagal mengirim review.";
    }
}

// Ambil pesan sukses dari URL
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $status = "Review successfully submitted, already in below";
}
?>

<?php 
include 'koneksi.php'; 

// Tambahkan fungsi ini di sini, di bagian paling atas
function getStars($rating) {
    $stars = '';
    for ($i = 0; $i < 5; $i++) {
        $stars .= ($i < $rating) ? '★' : '☆';
    }
    return $stars;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>   
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/chart.js"> </script>
    <meta charset="UTF-8">
    <title>Freeflow House</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body style="background-color: black;">
    <!-- NAVBAR -->
    <header class="nav">
        <div class="logo">FREEFLOW HOUSE</div>
        <nav>
            <a href="#home">Home</a>
            <a href="#services">Top Picks</a>
            <a href="#projects">Project</a>
            <a href="#contact">Kontak</a>
        </nav>
    </header>

    <!-- HERO SLIDER -->
    <section class="hero-slider" id="home">
        <div class="slides">
            <!-- SLIDE 1 -->
            <div class="slide active" style="
                background-image:
                linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                url('https://img.freepik.com/free-photo/cold-coffee-with-ice-cream_1220-4092.jpg?semt=ais_hybrid&w=740&q=80');">
                <div class="slide-content">
                    <h1>Where Good Coffee Begins</h1>
                    <p>A Variety of the Best Coffee Choices</p>
<button class="hero-btn" onclick="window.location.href='menu.php'">Explore Flavor</button>                </div>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="slide" style="
                background-image:
                linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                url('https://png.pngtree.com/thumb_back/fh260/background/20231008/pngtree-assorted-fast-food-varieties-displayed-on-a-textured-gray-table-image_13609478.png');">
                <div class="slide-contentt">
                    <h1>Hungry? Grab a quick bite</h1>
                    <p>Fill up first, then go again</p>
<button class="hero-btn" onclick="window.location.href='makan.php'">Let's eat</button>                </div>
            </div>

            <!-- SLIDE 3 (SUDAH ADA GAMBAR) -->
            <div class="slide slide-3" style="
                background-image:
                linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                url('https://indonightspot.com/wp-content/uploads/2023/03/Jenis-Jenis-Minuman-Beralkohol-yang-Wajib-Kamu-Pahami.jpg');">
                <div class="slide-contentt">
                    <h1>Cheers to the good days, and drinks for the tough ones</h1>
                    <p>Enjoy a relaxing atmosphere with our best blends</p>
<button class="hero-btn" onclick="window.location.href='gaya.php'">Which's ur favorite?</button>                </div>
            </div>

            <!-- SLIDE 4 -->
            <div class="slide" style="
                background-image:
                linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                url('https://images.squarespace-cdn.com/content/v1/54ee1058e4b02f562fa0a716/1689801391031-9QB2DMQ3N630012AIXY6/tAWTourJuly23-76.jpg');">
                <div class="slide-content">
                    <h1>Perfect vibes, trusted performance</h1>
                    <p>Special performance for special you</p>
                <button class="hero-btn" onclick="window.location.href='jadwal.php'">Schedule this week</button>              
              </div>
            </div>

             <!-- SLIDE 5 -->
            <div class="slide" style="
                background-image:
                linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                url('https://t3.ftcdn.net/jpg/01/87/10/84/360_F_187108498_iuyiNP6sfumvcHroXbnLPFTVyWKaQiEz.jpg');">
                <div class="slide-content">
                    <h1>Tonight’s the night?</h1>
                    <p>Choose ur spot!</p>
                <button class="hero-btn" onclick="window.location.href='reservasi.php'">Reservasi</button>              
                </div>
            </div> 
        </div>

        <!-- BUTTONS -->
        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>

    </section>

    <!-- OUR FAVORITE -->
    <section class="section" id="services">

         <!-- Video Background -->
        <video autoplay muted loop id="bg-video">
            <source src="background.mp4" type="video/mp4">
        </video>
    
        <div class="overlay"></div>
        <h2>OUR FAVORITES</h2>
        <div class="card-container">

        <?php 
    // Mengambil data dari tabel services
    $query = mysqli_query($conn, "SELECT * FROM services");
    
    // Looping data
    while($row = mysqli_fetch_array($query)) { 
        // Kita gunakan id untuk checkbox agar unik
        $id = $row['id'];
    ?>
        <div class="card">
            <input type="checkbox" id="toggle-<?php echo $id; ?>" class="toggle-coffee">
            <label for="toggle-<?php echo $id; ?>" class="card-link">
                <h3><?php echo $row['judul']; ?></h3>
                <p><?php echo $row['deskripsi']; ?></p>
            </label>
            <div class="coffee-display">
                <img src="<?php echo $row['gambar']; ?>" alt="<?php echo $row['judul']; ?>">
            </div>
        </div>
    <?php } ?>
</div>

</section>


    <!-- PROJECTS -->
<section class="projects" id="projects">
    <h2>About Freeflow House</h2>
    <div class="about-main-container">
        <div class="about-grid">
            <div class="about-card">
                <img src="https://nibble-images.b-cdn.net/nibble/original_images/bar_24_jam_jakarta_2.jpg?class=large" alt="story" class="about-img-small">
                <h3>Our Story</h3>
                <p>Freeflow House began with a deep love for quality coffee and a desire for a warm community space. What started as a small corner for caffeine lovers has evolved into a meaningful escape from the city hustle. We built this place as a safe home for creativity, connection, and comfort.</p>
            </div>            
            
            <div class="about-card">
                <img src="https://media-cdn.tripadvisor.com/media/photo-s/01/5b/3f/82/the-bar-and-stage-at.jpg" alt="concept" class="about-img-small">
                <h3>Our Concept</h3>
                <p>Freeflow House offers two environments: a casual coffeehouse during the day and a warm bar with a music vibe at night. It's a place to work, chat, heal, or celebrate. We designed this concept to allow visitors the freedom to discover their own version.</p>
            </div>

             <div class="about-card">
                <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/1d/85/98/7f/caption.jpg?w=1200&h=1200&s=1" alt="vibe" class="about-img-small">
                <h3>Our Vibe</h3>
                <p>Our atmosphere is carefully curated to ensure instant comfort from the moment you step inside. We blend warm lighting and rhythmic music to match your mood, whether for work or play. It is the perfect backdrop for you to find your own flow.</p>
            </div>
</div>

<div class="about-bottom-flex">
            <div class="bottom-item chart-section">
                <h3>Performance Data</h3>
                <div class="chart-wrapper">
                    <canvas id="myChart"></canvas>
                </div>
            </div>

    <a href="gallery.php" class="bottom-item gallery-special-link">
                <div class="gallery-floating-card">
                    <div class="gallery-image-box">
                        <img src="https://s.yimg.com/bj/fc72/fc72a2c9249f362539e126b2f61f8bbf.jpg" alt="gallery thumbnail">
                    </div>
                    <div class="gallery-text-box">
                        <span class="view-all">View All →</span>
                        <h4>Our Atmosphere</h4>
                        <p>Take a look at our daily flow, from morning brews to midnight grooves.</p>
                        <p>💌 Click here to up ur photo 💌</p>
                    </div>
                    <div class="card-glow"></div>
                </div>
            </a>
        </div> 

    </div>

</section>


    <!-- CONTACT -->
<section id="contact" class="contact-section">
    <div class="grid-contact">
        <div class="form-wrapper">
            <h3>Leave a Review</h3>
<?php if(isset($status)) { ?>
    <p style="color: #7dff9b; margin-bottom:15px;">
        <?php echo $status; ?>
    </p>
<?php } ?>

            <form action="#contact" method="POST">

    <input type="text" name="nama" placeholder="Nama" required>

    <select name="rating" required>
        <option value="">Choose Rating</option>
        <option value="5">★★★★★ - 5</option>
        <option value="4">★★★★☆ - 4</option>
        <option value="3">★★★☆☆ - 3</option>
        <option value="2">★★☆☆☆ - 2</option>
        <option value="1">★☆☆☆☆ - 1</option>
    </select>

    <textarea name="komentar" placeholder="Write a review" required></textarea>

    <button type="submit" name="kirim_review">
        Submit Review
    </button>

</form>

        </div>

        <div class="info-wrapper">
    <div class="info-card">
        <h3>Visit Us!</h3>
        <p>📍 Jl. Adi Sucipto No.KM 9.5, Blulukan, Colomadu, Karanganyar, Jawa Tengah 57174</p>
        <p>⏰ Open: 24 Hour</p>

        <div class="social-links" style="margin: 15px 0;">
            <a href="https://instagram.com/freeflow.house" target="_blank" style="text-decoration: none; color: #ffe4b3; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem;">
                <img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" width="18" style="filter: sepia(100%) saturate(300%) brightness(90%);"> @freeflow.house
            </a>
        </div>

       <div class="map-container" style="width: 100%; height: 160px; border-radius: 12px; overflow: hidden; margin: 15px 0; border: 1px solid rgba(255,228,179,0.2);">

    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.3064410042666!2d110.76378407588348!3d-7.541520674448905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a146498c69e6d%3A0x576c8e980f30871e!2sPoliteknik%20ATMI%20Surakarta%20(Kampus%202%20Gonzaga)!5e0!3m2!1sid!2sus!4v1778143319458!5m2!1sid!2sus"
        width="100%"
        height="100%"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>

</div>

<div class="facilities-grid" style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 5px; margin-bottom: 20px; text-align: center;">
    <div class="fac-item"><span style="display:block; font-size: 1.2rem;">📶</span><small style="font-size: 0.7rem; opacity: 0.8;">WiFi</small></div>
    <div class="fac-item"><span style="display:block; font-size: 1.2rem;">🔌</span><small style="font-size: 0.7rem; opacity: 0.8;">Plug</small></div>
    <div class="fac-item"><span style="display:block; font-size: 1.2rem;">🚬</span><small style="font-size: 0.7rem; opacity: 0.8;">Smoking</small></div>
    <div class="fac-item"><span style="display:block; font-size: 1.2rem;">🍸</span><small style="font-size: 0.7rem; opacity: 0.8;">Bar</small></div>
    <div class="fac-item"><span style="display:block; font-size: 1.2rem;">🎸</span><small style="font-size: 0.7rem; opacity: 0.8;">Stage</small></div>
    <div class="fac-item"><span style="display:block; font-size: 1.2rem;">🚗</span><small style="font-size: 0.7rem; opacity: 0.8;">Parking</small></div>
</div> 

        <a href="https://wa.me/62895328142080" class="wa-btn" style="display: block; text-align: center;">Chat via WhatsApp</a>
    </div>
</div> 

    <div class="marquee-container" style="margin-top: 40px;">
        <div class="marquee-track">
            <?php
    $rev = mysqli_query($conn, "SELECT * FROM reviews");
    // Masukkan data ke array dulu agar urutannya konsisten
    $data_reviews = [];
    while($row = mysqli_fetch_array($rev)) {
        $data_reviews[] = $row;
    }

    // Loop 2x untuk duplikasi
    for($i=0; $i<2; $i++) { 
        foreach($data_reviews as $r) {
            echo "<div class='review-card'>" . 
                    "<div class='stars'>" . getStars($r['rating']) . "</div>" .
                    "<p>'{$r['komentar']}'</p>" .
                    "<small><b>- {$r['nama']}</b></small>" .
                 "</div>";
        }
    }
    ?>
</div>
    </div>
</section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2025 Free Flow • Let the Good Times Flow</p>
<p>Thank you for being part of our rhythm. See you at the next session! </p>
                <p>Angela Pauline</p>

    </footer>


    <script>
    // --- 1. SCRIPT SLIDER (TIDAK BERUBAH) ---
    let currentIndex = 0;
    const slides = document.querySelectorAll(".slide");

    function showSlide(newIndex, direction = "next") {
        const currentSlide = slides[currentIndex];
        const nextSlide = slides[newIndex];
        slides.forEach(slide => {
            slide.classList.remove("active", "exit-left", "exit-right");
        });
        if (direction === "next") {
            currentSlide.classList.add("exit-left");
        } else {
            currentSlide.classList.add("exit-right");
        }
        nextSlide.classList.add("active");
        currentIndex = newIndex;
    }

    document.querySelector(".next").onclick = () => {
        let next = (currentIndex + 1) % slides.length;
        showSlide(next, "next");
        restartAuto();
    };

    document.querySelector(".prev").onclick = () => {
        let prev = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(prev, "prev");
        restartAuto();
    };

    let autoSlide = setInterval(() => {
        let next = (currentIndex + 1) % slides.length;
        showSlide(next, "next");
    }, 4000);

    function restartAuto() {
        clearInterval(autoSlide);
        autoSlide = setInterval(() => {
            let next = (currentIndex + 1) % slides.length;
            showSlide(next, "next");
        }, 4000);
    }

    // --- 2. SCRIPT CHART (YANG DIGANTI BAGIAN INI) ---
    const ctx = document.getElementById('myChart').getContext('2d');
    
    const chartFreeflow = new Chart(ctx, {
        type: 'bar',
        data: {
            // Kita gunakan data dari PHP (variabel $labels dan $values yang dibuat di atas)
            labels: <?php echo json_encode($labels); ?>, 
            datasets: [{
                label: 'Rating Freeflow House',
                data: <?php echo json_encode($values); ?>,
                backgroundColor: 'rgba(255, 200, 120, 0.6)',
                borderColor: 'rgba(255, 200, 120, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: { color: 'white' } 
                },
                x: { ticks: { color: 'white' } }
            },
            plugins: {
                legend: { labels: { color: 'white' } }
            }
        }
    });
</script>

<script>
const cards = document.querySelectorAll('.card');

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        } else {
            entry.target.classList.remove('show'); // 🔥 ini bikin animasi repeat
        }
    });
}, {
    threshold: 0.2 // muncul saat 20% kelihatan
});

cards.forEach(card => {
    observer.observe(card);
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // 1. Pantau Kartu Atas (Story, Concept, Vibe)
    const kartuAbout = document.querySelectorAll('.about-card');
    // 2. Pantau Elemen Bawah (Chart, Text, Gallery)
    const bottomItems = document.querySelectorAll('.bottom-item');
    
    const generalObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            // Logika untuk kartu atas (dengan delay berurutan)
            if (entry.target.classList.contains('about-card')) {
                const index = Array.from(kartuAbout).indexOf(entry.target);
                if (entry.isIntersecting) {
                    entry.target.style.transitionDelay = (index * 0.2) + "s";
                    entry.target.classList.add('show');
                } else {
                    entry.target.classList.remove('show');
                    entry.target.style.transitionDelay = "0s";
                }
            } 
            
            // Logika untuk elemen bawah (muncul bersamaan atau sedikit delay)
            if (entry.target.classList.contains('bottom-item')) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    // Restart animasi chart jika box chart muncul
                    if (entry.target.classList.contains('chart-box') && typeof chartFreeflow !== 'undefined') {
                        chartFreeflow.reset();
                        chartFreeflow.update();
                    }
                } else {
                    entry.target.classList.remove('show');
                }
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    });

    // Jalankan observer untuk semua elemen
    kartuAbout.forEach(card => generalObserver.observe(card));
    bottomItems.forEach(item => generalObserver.observe(item));
});
</script>

<script>

console.log("loader jalan");

document.addEventListener("DOMContentLoaded", () => {

    const loader = document.getElementById("page-loader");

    // semua tombol/menu yg mau dikasih loading
    const animatedLinks = [
        "menu.php",
        "makan.php",
        "gaya.php",
        "jadwal.php",
\    ];

    document.querySelectorAll("a, button").forEach(el => {

        el.addEventListener("click", function(e) {

            let target = "";

            // kalau button pakai onclick location.href
            if (this.onclick) {
                const clickText = this.onclick.toString();

                animatedLinks.forEach(link => {
                    if (clickText.includes(link)) {
                        target = link;
                    }
                });
            }

            // kalau <a href="">
            if (this.href) {
                animatedLinks.forEach(link => {
                    if (this.href.includes(link)) {
                        target = link;
                    }
                });
            }

            // tampilkan loading
            if (target !== "") {
                e.preventDefault();

                loader.classList.add("active");

                setTimeout(() => {
                    window.location.href = target;
                }, 1200);
            }

        });

    });

});
</script>

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-content">
        <div class="coffee-spinner"></div>
        <p>Loading your vibe...</p>
    </div>
</div>

</body>
</html>
