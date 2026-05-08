<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation - Freeflow House</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #000;
            color: #ffe4b3;
            overflow-x: hidden;
        }

        /* --- KEYFRAMES ANIMASI --- */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate {
            opacity: 0; /* Default sembunyi sebelum animasi jalan */
        }

        .show-now {
            animation: fadeInUp 1.2s ease forwards;
        }

        /* --- SECTION 1: HERO --- */
        .hero-reservation {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('img/bg-reservasi.jpg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-reservation h1 {
            font-size: clamp(3rem, 10vw, 6rem);
            text-transform: uppercase;
            letter-spacing: 15px;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .btn-scroll {
            padding: 15px 35px;
            background: transparent;
            border: 2px solid #ffe4b3;
            color: #ffe4b3;
            text-decoration: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 50px;
            transition: 0.4s;
            cursor: pointer;
            margin-top: 20px;
        }

        .btn-scroll:hover {
            background: #ffe4b3;
            color: #000;
            transform: translateY(-5px);
        }

        /* --- SECTION 2: REFRESHING --- */
        .refreshing-section {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('img/bg-refreshing.jpg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .refreshing-section h2 {
            font-size: clamp(2rem, 5vw, 4rem);
            margin-bottom: 20px;
            max-width: 800px;
            line-height: 1.2;
            font-weight: 700;
        }

        .btn-home {
            margin-top: 30px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid #aaa;
            transition: 0.3s;
        }

        .btn-home:hover {
            color: #ffe4b3;
            border-color: #ffe4b3;
        }
    </style>
</head>
<body>

    <section class="hero-reservation">
        <h1 class="animate show-now" style="animation-delay: 0.2s;">Book A Table</h1>
        <a href="#refreshing" class="btn-scroll animate show-now" style="animation-delay: 0.5s;">Click Here</a>
    </section>

    <section id="refreshing" class="refreshing-section">
        <h2 class="animate" id="text-refresh">Sorry, we're closing for refreshing😋
            a.k.a GPT limit</h2>
        <p class="animate" id="subtext-refresh" style="letter-spacing: 3px; color: #fff; opacity: 0.7;">Stay tuned for our next vibe.</p>
        
        <a href="index.php" class="animate btn-home" id="btn-refresh">Back to Home Page</a>
    </section>

    <script>
        // Script untuk mendeteksi saat user scroll ke section bawah
        const refreshingSection = document.getElementById('refreshing');
        const elementsToAnimate = [
            document.getElementById('text-refresh'),
            document.getElementById('subtext-refresh'),
            document.getElementById('btn-refresh')
        ];

        const observerOptions = {
            threshold: 0.5 // Animasi jalan kalau 50% section sudah kelihatan
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Kasih animasi ke tiap elemen dengan jeda (staggered)
                    elementsToAnimate.forEach((el, index) => {
                        setTimeout(() => {
                            el.classList.add('show-now');
                        }, index * 300); // Tiap elemen beda 0.3 detik
                    });
                }
            });
        }, observerOptions);

        observer.observe(refreshingSection);
    </script>

</body>
</html>