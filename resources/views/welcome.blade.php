<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MIWA STORE</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    *{
      font-family: 'Poppins', sans-serif;
    }

    body{
      background:
      radial-gradient(circle at top left,#ff4db8 0%,transparent 20%),
      radial-gradient(circle at bottom right,#ff99cc 0%,transparent 20%),
      #0f0f14;
      overflow-x:hidden;
    }

    .glass{
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(14px);
      border:1px solid rgba(255,255,255,0.08);
    }

    .glow{
      box-shadow: 0 0 30px rgba(255, 0, 140, 0.25);
    }

    .card-hover:hover{
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 0 35px rgba(255, 0, 140, 0.4);
    }

    .slider{
      transition: transform .8s ease;
    }

    .banner-overlay{
      background: linear-gradient(to right,
      rgba(0,0,0,.75),
      rgba(0,0,0,.2));
    }

    .pink-text{
      background: linear-gradient(to right,#ff4db8,#ff8ac6);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

  </style>
</head>

<body class="text-white">

<!-- NAVBAR -->
<header class="fixed top-0 left-0 w-full z-50 glass border-b border-pink-500/10">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

    <h1 class="text-2xl font-extrabold pink-text">
      MIWA STORE
    </h1>

    <nav class="hidden md:flex gap-8 text-sm font-medium">
      <a href="#" class="hover:text-pink-400 transition">Beranda</a>
      <a href="#" class="hover:text-pink-400 transition">Topup</a>
      <a href="#" class="hover:text-pink-400 transition">Voucher</a>
      <a href="#" class="hover:text-pink-400 transition">Promo</a>
      <a href="#" class="hover:text-pink-400 transition">Kontak</a>
    </nav>

    <button class="bg-pink-500 hover:bg-pink-400 transition px-5 py-2 rounded-full font-semibold glow">
      Login
    </button>

  </div>
</header>

<!-- HERO BANNER -->
<section class="pt-28 px-5">

  <div class="relative max-w-7xl mx-auto flex items-center gap-5">

    <!-- BUTTON LEFT -->
    <button onclick="prevSlide()"
      class="hidden md:flex w-14 h-14 rounded-full glass text-2xl items-center justify-center hover:bg-pink-500/30 hover:scale-110 transition-all duration-300 shrink-0">
      ❮
    </button>

    <!-- SLIDER -->
    <div class="relative overflow-hidden rounded-[35px] glow flex-1">

      <div id="slider" class="flex slider">

        <!-- BANNER 1 -->
        <div class="min-w-full relative overflow-hidden">

          <img
            src="{{ asset('assets/img/banner1.png') }}"
            class="w-full h-auto"
            alt="Banner">

        </div>

        <!-- BANNER 2 -->
        <div class="min-w-full relative overflow-hidden">

          <img
            src="{{ asset('assets/img/banner2.png') }}"
            class="w-full h-auto"
            alt="Banner">

        </div>

      </div>

    </div>

    <!-- BUTTON RIGHT -->
    <button onclick="nextSlide()"
      class="hidden md:flex w-14 h-14 rounded-full glass text-2xl items-center justify-center hover:bg-pink-500/30 hover:scale-110 transition-all duration-300 shrink-0">
      ❯
    </button>

  </div>

</section>

<!-- INFO SECTION -->
<section class="max-w-7xl mx-auto px-5 py-10">

  <div class="grid md:grid-cols-3 gap-6">

    <!-- CARD -->
    <div class="glass rounded-3xl p-6 glow">

      <div class="w-14 h-14 rounded-2xl bg-pink-500/20 flex items-center justify-center text-2xl mb-5">
        ⚡
      </div>

      <h3 class="text-2xl font-bold">
        Proses Ngebut
      </h3>

      <p class="text-gray-400 mt-3 leading-relaxed">
        Baru bayar langsung masuk game.
        Gak pake pending bikin emosi 😵‍💫
      </p>

    </div>

    <!-- CARD -->
    <div class="glass rounded-3xl p-6 glow">

      <div class="w-14 h-14 rounded-2xl bg-pink-500/20 flex items-center justify-center text-2xl mb-5">
        💖
      </div>

      <h3 class="text-2xl font-bold">
        Harga Bestie
      </h3>

      <p class="text-gray-400 mt-3 leading-relaxed">
        Topup murah meriah tapi tetap aman.
        Dompet auto senyum ✨
      </p>

    </div>

    <!-- CARD -->
    <div class="glass rounded-3xl p-6 glow">

      <div class="w-14 h-14 rounded-2xl bg-pink-500/20 flex items-center justify-center text-2xl mb-5">
        🎮
      </div>

      <h3 class="text-2xl font-bold">
        Banyak Pilihan
      </h3>

      <p class="text-gray-400 mt-3 leading-relaxed">
        Roblox, MLBB, FF, Valorant sampai voucher tersedia lengkap.
      </p>

    </div>

  </div>

</section>

<!-- GAME LIST -->
<section class="max-w-7xl mx-auto px-5 py-16">

  <div class="flex items-center justify-between mb-8">

    <h2 class="text-3xl font-bold">
      Game Favorit 🎮
    </h2>

    <button class="text-pink-400 hover:text-pink-300">
      Lihat Semua →
    </button>

  </div>

  <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">

    <!-- CARD -->
    <div class="glass rounded-3xl overflow-hidden transition duration-300 card-hover">

      <div class="relative">

        <img
        src="https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?q=80&w=1974&auto=format&fit=crop"
        class="w-full aspect-square object-cover">

        <div class="absolute top-3 left-3 bg-pink-500 text-xs px-3 py-1 rounded-full font-bold">
          HOT 🔥
        </div>

      </div>

      <div class="p-4">

        <h3 class="font-bold text-lg">
          Roblox
        </h3>

        <p class="text-gray-400 text-sm mt-1">
          Robux Gamepass
        </p>

        <button class="mt-4 w-full bg-pink-500 hover:bg-pink-400 transition py-3 rounded-2xl font-semibold">
          Topup
        </button>

      </div>

    </div>



    <!-- CARD -->
    <div class="glass rounded-3xl overflow-hidden transition duration-300 card-hover">

      <img
      src="https://images.unsplash.com/photo-1542751110-97427bbecf20?q=80&w=2070&auto=format&fit=crop"
      class="w-full aspect-square object-cover">

      <div class="p-4">

        <h3 class="font-bold text-lg">
          Mobile Legends
        </h3>

        <p class="text-gray-400 text-sm mt-1">
          Diamond MLBB
        </p>

        <button class="mt-4 w-full bg-pink-500 hover:bg-pink-400 transition py-3 rounded-2xl font-semibold">
          Topup
        </button>

      </div>

    </div>



    <!-- CARD -->
    <div class="glass rounded-3xl overflow-hidden transition duration-300 card-hover">

      <img
      src="https://images.unsplash.com/photo-1511882150382-421056c89033?q=80&w=1974&auto=format&fit=crop"
      class="w-full aspect-square object-cover">

      <div class="p-4">

        <h3 class="font-bold text-lg">
          Valorant
        </h3>

        <p class="text-gray-400 text-sm mt-1">
          VP Murah
        </p>

        <button class="mt-4 w-full bg-pink-500 hover:bg-pink-400 transition py-3 rounded-2xl font-semibold">
          Topup
        </button>

      </div>

    </div>



    <!-- CARD -->
    <div class="glass rounded-3xl overflow-hidden transition duration-300 card-hover">

      <img
      src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?q=80&w=2070&auto=format&fit=crop"
      class="w-full aspect-square object-cover">

      <div class="p-4">

        <h3 class="font-bold text-lg">
          Free Fire
        </h3>

        <p class="text-gray-400 text-sm mt-1">
          Diamond FF
        </p>

        <button class="mt-4 w-full bg-pink-500 hover:bg-pink-400 transition py-3 rounded-2xl font-semibold">
          Topup
        </button>

      </div>

    </div>



    <!-- CARD -->
    <div class="glass rounded-3xl overflow-hidden transition duration-300 card-hover">

      <img
      src="https://images.unsplash.com/photo-1560253023-3ec5d502959f?q=80&w=1974&auto=format&fit=crop"
      class="w-full aspect-square object-cover">

      <div class="p-4">

        <h3 class="font-bold text-lg">
          Genshin
        </h3>

        <p class="text-gray-400 text-sm mt-1">
          Genesis Crystal
        </p>

        <button class="mt-4 w-full bg-pink-500 hover:bg-pink-400 transition py-3 rounded-2xl font-semibold">
          Topup
        </button>

      </div>

    </div>

  </div>

</section>

<!-- CATEGORY GAME -->
<section class="max-w-7xl mx-auto px-5 pb-16">

    <!-- CATEGORY BUTTON -->
    <div class="flex flex-wrap gap-4 mb-8">

        <button class="bg-pink-500 text-white px-5 py-2 rounded-full text-sm font-bold shadow-lg shadow-pink-500/30">
            GAME ID FAVORITE
        </button>

        <button class="glass px-5 py-2 rounded-full text-sm hover:bg-pink-500/20 transition">
            KEBUTUHAN ROBLOX
        </button>

        <button class="glass px-5 py-2 rounded-full text-sm hover:bg-pink-500/20 transition">
            TOP UP LOGIN
        </button>

        <button class="glass px-5 py-2 rounded-full text-sm hover:bg-pink-500/20 transition">
            GIFT CARD
        </button>

    </div>


    <!-- GAME GRID -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <!-- CARD -->
        <div class="glass rounded-2xl overflow-hidden hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(255,0,140,0.4)] transition duration-300">

            <img 
            src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=2070&auto=format&fit=crop"
            class="w-full h-60 object-cover">

            <div class="p-4">

                <h3 class="font-bold text-lg">
                    VALORANT
                </h3>

                <p class="text-gray-400 text-sm">
                    Riot Games
                </p>

            </div>

        </div>



        <!-- CARD -->
        <div class="glass rounded-2xl overflow-hidden hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(255,0,140,0.4)] transition duration-300">

            <img 
            src="https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=2071&auto=format&fit=crop"
            class="w-full h-60 object-cover">

            <div class="p-4">

                <h3 class="font-bold text-lg">
                    HONOR OF KINGS
                </h3>

                <p class="text-gray-400 text-sm">
                    Level Infinite
                </p>

            </div>

        </div>



        <!-- CARD -->
        <div class="glass rounded-2xl overflow-hidden hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(255,0,140,0.4)] transition duration-300">

            <img 
            src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?q=80&w=2070&auto=format&fit=crop"
            class="w-full h-60 object-cover">

            <div class="p-4">

                <h3 class="font-bold text-lg">
                    FREE FIRE
                </h3>

                <p class="text-gray-400 text-sm">
                    GARENA
                </p>

            </div>

        </div>



        <!-- CARD -->
        <div class="glass rounded-2xl overflow-hidden hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(255,0,140,0.4)] transition duration-300">

            <img 
            src="https://images.unsplash.com/photo-1542751110-97427bbecf20?q=80&w=2070&auto=format&fit=crop"
            class="w-full h-60 object-cover">

            <div class="p-4">

                <h3 class="font-bold text-lg">
                    PUBG MOBILE
                </h3>

                <p class="text-gray-400 text-sm">
                    Tencent Games
                </p>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="border-t border-white/10 mt-20">

  <div class="max-w-7xl mx-auto px-5 py-10">

    <div class="flex flex-col md:flex-row justify-between gap-10">

      <div>

        <h2 class="text-3xl font-extrabold pink-text">
          MIWA STORE
        </h2>

        <p class="text-gray-400 mt-4 max-w-md">
          Website topup game aesthetic paling kece,
          murah, cepat dan bikin dompet tetap aman 💖
        </p>

      </div>

      <div class="flex gap-4">

        <button class="w-12 h-12 rounded-full glass hover:bg-pink-500/30 transition">
          💖
        </button>

        <button class="w-12 h-12 rounded-full glass hover:bg-pink-500/30 transition">
          🎮
        </button>

        <button class="w-12 h-12 rounded-full glass hover:bg-pink-500/30 transition">
          ✨
        </button>

      </div>

    </div>

  </div>

</footer>



<script>

  let currentSlide = 0;

  const slider = document.getElementById('slider');

  const totalSlides = 2;

  function updateSlider(){
    slider.style.transform =
    `translateX(-${currentSlide * 100}%)`;
  }

  function nextSlide(){
    currentSlide =
    (currentSlide + 1) % totalSlides;
    updateSlider();
  }

  function prevSlide(){
    currentSlide =
    (currentSlide - 1 + totalSlides) % totalSlides;
    updateSlider();
  }

  setInterval(nextSlide,5000);

</script>

</body>
</html>