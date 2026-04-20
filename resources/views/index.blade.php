<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CardDeals LK | Find the Best Credit Card Discounts in Sri Lanka</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script>
    // Apply saved theme BEFORE Tailwind loads so .dark class is on <html> at scan time
    (function() {
      const saved = localStorage.getItem('theme');
      if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      }
    })();
    window.toggleTheme = function() {
      const root = document.documentElement;
      const isDark = root.classList.toggle('dark');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    };
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
          colors: {
            brand: {
              50:  '#ECFDF5',
              100: '#D1FAE5',
              200: '#A7F3D0',
              400: '#34D399',
              500: '#10B981',
              600: '#059669',
              700: '#047857',
            }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; scroll-padding-top: 100px; }
    html { scroll-padding-top: 100px; }
    .wave-bg {
      background-image:
        radial-gradient(ellipse at top left, rgba(16, 185, 129, 0.08), transparent 50%),
        radial-gradient(ellipse at top right, rgba(16, 185, 129, 0.05), transparent 50%);
    }
    .wavy-line {
      display: block;
      width: 100%;
      height: 50px;
      background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 50' preserveAspectRatio='none'><path d='M0 25 Q 150 0 300 25 T 600 25 T 900 25 T 1200 25' fill='none' stroke='%2310B981' stroke-width='6' stroke-linecap='round' stroke-dasharray='1 14'/></svg>");
      background-size: 100% 100%;
      background-repeat: no-repeat;
    }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { scrollbar-width: none; -ms-overflow-style: none; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    /* Scroll-morph hero cards */
    .morph-card {
      position: absolute;
      left: 50%;
      top: 50%;
      width: 100px;
      height: 65px;
      margin-left: -50px;
      margin-top: -32px;
      transition: none;
      will-change: transform, opacity;
      transform-style: preserve-3d;
      perspective: 800px;
      cursor: pointer;
    }
    @media (min-width: 640px) {
      .morph-card { width: 140px; height: 90px; margin-left: -70px; margin-top: -45px; }
    }
    @media (min-width: 1024px) {
      .morph-card { width: 170px; height: 108px; margin-left: -85px; margin-top: -54px; }
    }
    .morph-card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transition: transform 0.5s cubic-bezier(0.4,0,0.2,1);
    }
    .morph-card:hover .morph-card-inner { transform: rotateY(180deg); }
    .morph-card-face {
      position: absolute;
      inset: 0;
      backface-visibility: hidden;
      border-radius: 12px;
      overflow: hidden;
    }
    .morph-card-back {
      transform: rotateY(180deg);
    }
    .hero-text-fade {
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    @keyframes morphPulse {
      0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); }
      50% { box-shadow: 0 0 30px 8px rgba(16,185,129,0.15); }
    }
  </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased transition-colors">

  <!-- ========== NAV ========== -->
  <nav class="sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-gray-950/80 border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-3 md:py-4 flex items-center justify-between gap-3">
      <!-- Logo -->
      <a href="/" class="flex items-center gap-2 shrink-0">
        <div class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-brand-500 flex items-center justify-center">
          <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h2m4 0h4M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
        <span class="text-lg md:text-xl font-extrabold tracking-tight">CardDeals<span class="text-brand-500">.LK</span></span>
      </a>

      <!-- Desktop nav links -->
      <div id="navLinks" class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700 dark:text-gray-300">
        <a href="#search" class="hover:text-brand-600 transition">Search</a>
        <a href="/merchants" class="hover:text-brand-600 transition">Merchants</a>
        <a href="#offers" class="hover:text-brand-600 transition">Top Offers</a>
        <a href="#banks" class="hover:text-brand-600 transition">Banks</a>
        <a href="#categories" class="hover:text-brand-600 transition">Categories</a>
        <a href="/compare" class="hover:text-brand-600 transition">Compare</a>
      </div>

      <!-- Desktop mini search (hidden on mobile, shown when hero search scrolls away) -->
      <div id="navSearch" class="hidden items-center gap-2 flex-1 max-w-sm mx-4">
        <div class="flex-1 flex items-center gap-2 bg-gray-100 dark:bg-gray-800 rounded-full px-4 py-2">
          <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input id="navSearchInput" type="text" placeholder="Search merchants..."
            class="flex-1 bg-transparent text-sm outline-none placeholder:text-gray-400" autocomplete="off"/>
        </div>
        <button id="navSearchBtn" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold rounded-full transition shrink-0">
          Search
        </button>
      </div>

      <!-- Right side: theme toggle + hamburger -->
      <div class="flex items-center gap-2">
        <button id="themeToggle" onclick="toggleTheme()" aria-label="Toggle theme"
          class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-gray-200 dark:border-gray-700 hover:border-brand-400 flex items-center justify-center text-gray-700 dark:text-gray-300 transition">
          <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
          </svg>
          <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
        </button>
        <!-- Hamburger (mobile only) -->
        <button id="hamburgerBtn" aria-label="Open menu"
          class="md:hidden w-9 h-9 rounded-full border border-gray-200 dark:border-gray-700 hover:border-brand-400 flex items-center justify-center text-gray-700 dark:text-gray-300 transition">
          <svg id="hamburgerIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg id="hamburgerCloseIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile dropdown menu -->
    <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 dark:border-gray-800 bg-white/95 dark:bg-gray-950/95 backdrop-blur-md">
      <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
        <!-- Mobile search bar -->
        <div id="mobileNavSearch" class="flex items-center gap-2 bg-gray-100 dark:bg-gray-800 rounded-xl px-4 py-2.5 mb-3">
          <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input id="mobileSearchInput" type="text" placeholder="Search merchants..."
            class="flex-1 bg-transparent text-sm outline-none placeholder:text-gray-400" autocomplete="off"/>
          <button id="mobileSearchBtn" class="px-3 py-1.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition">
            Go
          </button>
        </div>
        <!-- Mobile nav links -->
        <a href="#search" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 transition">
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          Search
        </a>
        <a href="/merchants" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 transition">
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
          Merchants
        </a>
        <a href="#offers" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 transition">
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
          Top Offers
        </a>
        <a href="#banks" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 transition">
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h2m4 0h4M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          Banks
        </a>
        <a href="#categories" class="mobile-nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 transition">
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
          Categories
        </a>
      </div>
    </div>
  </nav>

  <!-- ========== HERO — SCROLL MORPH ========== -->
  @php
    $heroBankColors = [
      'combank' => ['#E01C24','#003B7A'],
      'sampath' => ['#E3000F','#F9A01B'],
      'hnb'     => ['#00529B','#E8B84B'],
      'boc'     => ['#003DA5','#FFD700'],
      'ndb'     => ['#004A97','#F7941D'],
      'peoples' => ['#D22B2B','#1A1A1A'],
    ];
  @endphp
  <section id="heroMorph" class="relative w-full h-[100svh] min-h-[600px] max-h-[900px] overflow-hidden bg-gradient-to-b from-white via-brand-50/30 to-white dark:from-gray-950 dark:via-gray-900 dark:to-gray-950">

    <!-- Glow -->
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
      <div class="w-[500px] h-[500px] bg-brand-400/10 dark:bg-brand-500/5 rounded-full blur-[100px]"></div>
    </div>

    <!-- Phase 1: Intro text (fades out on scroll) -->
    <div id="morphIntroText" class="hero-text-fade absolute inset-0 z-10 flex flex-col items-center justify-center text-center px-4 pointer-events-none">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1] mb-4">
        Find Your Best<br>
        <span class="bg-gradient-to-r from-brand-500 to-teal-500 bg-clip-text text-transparent">Credit Card</span> Deals
      </h1>
      <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 max-w-md mb-6">
        Compare discounts from {{ $stats['banks'] }} Sri Lankan banks at {{ number_format($stats['merchants']) }}+ merchants.
      </p>
      <p class="text-[10px] font-bold tracking-[0.25em] uppercase text-gray-400 dark:text-gray-500 animate-pulse">Scroll to explore</p>
    </div>

    <!-- Phase 2: Main content (fades in after morph) -->
    <div id="morphMainContent" class="hero-text-fade absolute inset-0 z-10 flex flex-col items-center justify-start pt-[6vh] sm:pt-[8vh] text-center px-4 pointer-events-none" style="opacity:0; transform:translateY(20px)">
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight mb-3">
        {{ number_format($stats['offers']) }}+ Deals, One Place
      </h2>
      <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 max-w-lg mb-5 leading-relaxed">
        Compare credit card offers across {{ $stats['banks'] }} Sri Lankan banks. Find the best discounts on dining, shopping, travel & more.
      </p>

      <!-- Search bar -->
      <div id="search" class="w-full max-w-xl pointer-events-auto">
        <div class="bg-white dark:bg-gray-900 border-2 border-gray-200 dark:border-gray-700 hover:border-brand-400 focus-within:border-brand-500 rounded-2xl shadow-lg shadow-brand-500/5 p-2 transition">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-400 ml-2 sm:ml-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input id="searchInput" type="text" placeholder="Search any merchant..." class="flex-1 min-w-0 px-2 py-3 text-sm sm:text-base bg-transparent outline-none placeholder:text-gray-400" autocomplete="off"/>
            <button id="searchBtn" class="px-4 sm:px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-xl transition flex items-center gap-2 shrink-0 text-sm sm:text-base">
              Search
              <svg class="w-4 h-4 hidden sm:block" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Buttons -->
      <div class="flex flex-wrap items-center gap-3 mt-4 justify-center pointer-events-auto">
        <a href="/merchants" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 dark:bg-white dark:text-gray-900 text-white text-sm font-semibold rounded-full hover:bg-gray-800 dark:hover:bg-gray-100 transition">
          Browse Merchants
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <a href="#offers" class="inline-flex items-center gap-2 px-5 py-2.5 border border-gray-300 dark:border-gray-600 text-sm font-semibold rounded-full hover:border-brand-400 hover:text-brand-600 transition">
          Discover Offers
        </a>
      </div>
    </div>

    <!-- Card container -->
    <div id="morphDeck" class="absolute inset-0 z-5">
      @foreach($banks as $index => $bank)
        @if($index < min(count($banks), 6))
          @php $bc = $heroBankColors[$bank->slug] ?? ['#6b7280','#374151']; @endphp
          <div class="morph-card" data-index="{{ $index }}">
            <div class="morph-card-inner">
              <!-- Front -->
              <div class="morph-card-face shadow-xl" style="background: linear-gradient(135deg, {{ $bc[0] }}, {{ $bc[1] }});">
                <div class="absolute -top-4 -right-4 w-16 h-16 bg-white/10 rounded-full"></div>
                <div class="absolute -bottom-3 -left-3 w-12 h-12 bg-white/5 rounded-full"></div>
                <div class="relative z-10 p-2 sm:p-3 flex flex-col justify-between h-full text-white">
                  <div class="flex items-start justify-between">
                    <span class="text-[7px] sm:text-[9px] font-bold uppercase tracking-widest opacity-80">{{ $bank->name }}</span>
                    <div class="w-5 h-3.5 sm:w-7 sm:h-5 bg-gradient-to-br from-yellow-300/70 to-yellow-500/50 rounded-sm border border-white/15"></div>
                  </div>
                  <div class="flex gap-1 sm:gap-1.5">
                    @for($g = 0; $g < 4; $g++)
                      <div class="flex gap-[2px]">
                        @for($d = 0; $d < 4; $d++)
                          <span class="w-[2px] h-[2px] sm:w-1 sm:h-1 bg-white/40 rounded-full"></span>
                        @endfor
                      </div>
                    @endfor
                  </div>
                  <div class="flex items-end justify-between">
                    <div>
                      <div class="text-sm sm:text-lg lg:text-xl font-extrabold leading-none">{{ $bank->offer_count }}</div>
                      <div class="text-[6px] sm:text-[8px] uppercase tracking-wider opacity-50 font-medium">Offers</div>
                    </div>
                    <div class="text-[6px] sm:text-[8px] uppercase tracking-wider opacity-40">CardDeals.LK</div>
                  </div>
                </div>
              </div>
              <!-- Back -->
              <div class="morph-card-face morph-card-back shadow-xl bg-gray-900 dark:bg-gray-800 flex items-center justify-center">
                <div class="text-center">
                  <div class="text-[8px] sm:text-[10px] font-bold text-brand-400 uppercase tracking-widest mb-1">{{ $bank->name }}</div>
                  <div class="text-xs sm:text-sm font-semibold text-white">{{ $bank->offer_count }} Offers</div>
                  <div class="text-[7px] sm:text-[8px] text-gray-400 mt-1">Flip to view</div>
                </div>
              </div>
            </div>
          </div>
        @endif
      @endforeach
    </div>

    <!-- Scroll progress indicator -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20">
      <div class="w-8 h-14 rounded-full border-2 border-gray-300 dark:border-gray-600 flex items-start justify-center p-1.5 opacity-60">
        <div id="scrollDot" class="w-1.5 h-3 bg-brand-500 rounded-full transition-transform"></div>
      </div>
    </div>

  </section>

  <!-- ========== BANK CARDS (below hero) ========== -->
  @php
    $bankCardAccents = [
      'combank' => ['from' => '#E01C24', 'to' => '#003B7A'],
      'sampath' => ['from' => '#E3000F', 'to' => '#F9A01B'],
      'hnb'     => ['from' => '#00529B', 'to' => '#E8B84B'],
      'boc'     => ['from' => '#003DA5', 'to' => '#FFD700'],
      'ndb'     => ['from' => '#004A97', 'to' => '#F7941D'],
      'peoples' => ['from' => '#D22B2B', 'to' => '#1A1A1A'],
    ];
    $bankCardLogoExt = [
      'combank' => 'png', 'sampath' => 'png', 'hnb' => 'svg',
      'boc' => 'png', 'ndb' => 'png', 'peoples' => 'png',
    ];
    $bankDescriptions = [
      'combank' => 'Browse all Commercial Bank credit card offers and discounts',
      'sampath' => 'Explore Sampath Bank card deals across dining, travel, and more',
      'hnb'     => 'Find HNB credit card promotions at top merchants island-wide',
      'boc'     => 'Discover Bank of Ceylon card discounts and cashback offers',
      'ndb'     => 'See NDB Bank credit card deals on shopping, fuel, and dining',
      'peoples' => "Check People's Bank card offers and exclusive merchant discounts",
    ];
  @endphp
  <section class="py-10 sm:py-14 bg-brand-50/50 dark:bg-gray-900 overflow-hidden">
    <div class="relative" id="bankMarquee">
      <!-- Fade edges -->
      <div class="absolute left-0 top-0 bottom-0 w-16 sm:w-24 bg-gradient-to-r from-[#f6fdf9] dark:from-gray-900 to-transparent z-10 pointer-events-none"></div>
      <div class="absolute right-0 top-0 bottom-0 w-16 sm:w-24 bg-gradient-to-l from-[#f6fdf9] dark:from-gray-900 to-transparent z-10 pointer-events-none"></div>

      <!-- Scrolling track (duplicated for seamless loop) -->
      <div class="flex gap-4 sm:gap-5 animate-marquee hover:[animation-play-state:paused]" style="width: max-content;">
        @for ($loop_i = 0; $loop_i < 2; $loop_i++)
        @foreach ($banks as $bank)
        @php
          $bExt = $bankCardLogoExt[$bank->slug] ?? 'png';
        @endphp
        <a href="{{ url('/merchants?bank=' . $bank->slug) }}"
           class="group shrink-0 w-[180px] sm:w-[210px] bg-white dark:bg-gray-800 rounded-2xl p-5 sm:p-6 text-center border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
          <!-- Arrow icon top-right -->
          <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
          </div>

          <!-- Bank logo -->
          <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 rounded-2xl bg-gray-50 dark:bg-gray-700 border border-gray-100 dark:border-gray-600 flex items-center justify-center p-3 group-hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/banks/' . $bank->slug . '.' . $bExt) }}"
                 alt="{{ $bank->name }}"
                 class="w-full h-full object-contain">
          </div>

          <!-- Bank name -->
          <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 mb-1.5">{{ $bank->name }}</h3>

          <!-- Stats -->
          <p class="text-[11px] sm:text-xs text-gray-400 dark:text-gray-500 leading-relaxed">{{ $bank->card_count }} cards &middot; {{ $bank->offer_count }} offers</p>
        </a>
        @endforeach
        @endfor
      </div>
    </div>

    <style>
      @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
      }
      .animate-marquee {
        animation: marquee 25s linear infinite;
      }
    </style>
  </section>

  <!-- ========== MEGA DEALS SLIDER ========== -->
  @if (!empty($mega_offers))
  <section class="py-10 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex items-end justify-between mb-8 sm:mb-12">
        <div>
          <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold">Biggest Discounts</h2>
          <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 mt-2 max-w-lg">Top deals by discount percentage, updated daily</p>
        </div>
        <div class="hidden sm:flex gap-2 shrink-0">
          <button onclick="scrollMegaDeals(-1)" id="megaPrev"
            class="w-10 h-10 rounded-full bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:border-brand-400 hover:bg-brand-50 dark:hover:bg-gray-800 flex items-center justify-center transition disabled:opacity-30 disabled:cursor-not-allowed">
            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
          </button>
          <button onclick="scrollMegaDeals(1)" id="megaNext"
            class="w-10 h-10 rounded-full bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 hover:border-brand-400 hover:bg-brand-50 dark:hover:bg-gray-800 flex items-center justify-center transition disabled:opacity-30 disabled:cursor-not-allowed">
            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div class="w-full">
      <div id="megaDealsTrack" class="flex gap-4 sm:gap-5 overflow-x-auto scrollbar-hide snap-x scroll-smooth" style="padding-left: max(1.5rem, calc(50vw - 560px)); padding-right: max(1.5rem, calc(50vw - 560px)); scroll-padding-left: max(1.5rem, calc(50vw - 560px));">
        @php
          $bankGradients = [
            'combank' => 'from-[#E01C24] via-[#003B7A] to-[#002855]',
            'sampath' => 'from-[#E3000F] via-[#F9A01B] to-[#C7800E]',
            'hnb'     => 'from-[#00529B] via-[#E8B84B] to-[#003D73]',
            'boc'     => 'from-[#003DA5] via-[#FFD700] to-[#002D7A]',
            'ndb'     => 'from-[#004A97] via-[#F7941D] to-[#003570]',
            'peoples' => 'from-[#D22B2B] via-[#1A1A1A] to-[#8B1A1A]',
            'hsbc'    => 'from-[#DB0011] via-[#1A1A1A] to-[#8B0009]',
            'seylan'  => 'from-[#0074C8] via-[#00ADEF] to-[#005A9E]',
          ];
          $fallbackGradient = 'from-emerald-600 via-teal-500 to-cyan-700';
        @endphp
        @foreach ($mega_offers as $i => $offer)
        <button type="button"
          data-offer='@json($offer)'
          class="offer-card mega-card shrink-0 snap-start text-left w-[280px] sm:w-[320px] lg:w-[350px] group"
          data-index="{{ $i }}">
          <div class="relative h-full min-h-[360px] sm:min-h-[400px] overflow-hidden rounded-2xl bg-gradient-to-br {{ $bankGradients[$offer->bank_slug] ?? $fallbackGradient }}">
            <!-- Decorative elements -->
            <div class="absolute top-0 right-0 w-40 h-40 rounded-full bg-white/10 -translate-y-1/3 translate-x-1/4"></div>
            <div class="absolute top-1/3 left-0 w-24 h-24 rounded-full bg-white/5 -translate-x-1/2"></div>
            <div class="absolute bottom-1/4 right-0 w-32 h-32 rounded-full bg-black/10 translate-x-1/3"></div>
            <!-- Gradient overlay for text readability -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>

            <!-- Top: discount badge -->
            <div class="relative p-5 sm:p-6">
              <span class="inline-flex items-center px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-[10px] sm:text-xs font-bold rounded-full uppercase tracking-wide border border-white/20">
                {{ $offer->bank_name }}
              </span>
              <div class="mt-6 sm:mt-8">
                <div class="text-6xl sm:text-7xl font-black text-white leading-none tracking-tight">
                  {{ $offer->discount_percent ?: '—' }}
                </div>
                <div class="text-xs text-white/60 font-semibold uppercase tracking-[0.2em] mt-1">Discount</div>
              </div>
            </div>

            <!-- Bottom: merchant info -->
            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
              <h3 class="text-lg sm:text-xl font-bold text-white mb-2 line-clamp-2">{{ $offer->merchant }}</h3>
              @if ($offer->category)
                <p class="text-sm text-white/70 capitalize mb-4">{{ $offer->category }}</p>
              @endif
              <div class="flex items-center justify-between">
                @if ($offer->valid_until)
                  <span class="text-xs text-white/50">Until {{ $offer->valid_until }}</span>
                @else
                  <span></span>
                @endif
                <span class="inline-flex items-center text-sm text-white font-medium group-hover:translate-x-1 transition-transform">
                  View deal
                  <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                  </svg>
                </span>
              </div>
            </div>
          </div>
        </button>
        @endforeach
      </div>

      <!-- Dot indicators -->
      <div id="megaDots" class="mt-6 flex justify-center gap-2">
        @foreach ($mega_offers as $i => $offer)
          <button class="mega-dot w-2 h-2 rounded-full transition-all duration-300 {{ $i === 0 ? 'bg-brand-500 w-6' : 'bg-gray-300 dark:bg-gray-600' }}"
            data-index="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"></button>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- ========== SEARCH RESULTS ========== -->
  <section id="results" class="px-6 pb-16 hidden scroll-mt-24">
    <div class="max-w-6xl mx-auto pt-12">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h2 class="text-3xl md:text-4xl font-extrabold">Search Results</h2>
          <p class="text-gray-500 dark:text-gray-400 mt-1" id="resultsMeta"></p>
        </div>
        <button onclick="clearSearch()" class="text-sm text-gray-500 hover:text-brand-600 font-medium">
          ✕ Clear
        </button>
      </div>
      <div id="resultsGrid" class="flex flex-wrap justify-center gap-5 pb-4"></div>
    </div>
  </section>

  <!-- ========== TOP OFFERS ========== -->
  <section id="offers" class="px-4 sm:px-6 py-12 sm:py-20 bg-gray-50 dark:bg-gray-900">
    @php
      $bankColors = [
        'combank' => ['bg' => '#003B7A', 'light' => '#E01C241a', 'text' => '#E01C24'],
        'sampath' => ['bg' => '#E3000F', 'light' => '#E3000F1a', 'text' => '#E3000F'],
        'hnb'     => ['bg' => '#00529B', 'light' => '#00529B1a', 'text' => '#00529B'],
        'boc'     => ['bg' => '#003DA5', 'light' => '#003DA51a', 'text' => '#003DA5'],
        'ndb'     => ['bg' => '#004A97', 'light' => '#004A971a', 'text' => '#004A97'],
        'peoples' => ['bg' => '#D22B2B', 'light' => '#D22B2B1a', 'text' => '#D22B2B'],
        'hsbc'    => ['bg' => '#DB0011', 'light' => '#DB00111a', 'text' => '#DB0011'],
        'seylan'  => ['bg' => '#0074C8', 'light' => '#0074C81a', 'text' => '#0074C8'],
      ];
    @endphp
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-8 sm:mb-12">
        <h2 class="text-2xl sm:text-4xl md:text-5xl font-extrabold">Top Offers Right Now</h2>
        <p class="text-sm sm:text-lg text-gray-600 dark:text-gray-400 mt-2 sm:mt-3">The biggest discounts available across all banks</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        @foreach ($top_offers as $offer)
        @php $bc = $bankColors[$offer->bank_slug] ?? ['bg' => '#059669', 'light' => '#0596691a', 'text' => '#059669']; @endphp
        <button type="button"
          data-offer='@json($offer)'
          class="offer-card text-left bg-white dark:bg-gray-800 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group relative">
          <!-- Bank color left accent -->
          <div class="absolute left-0 top-0 bottom-0 w-1.5 rounded-l-2xl" style="background: {{ $bc['bg'] }};"></div>
          <div class="pl-5 pr-4 sm:pl-6 sm:pr-5 py-4 sm:py-5">
            <!-- Top row: bank badge + discount -->
            <div class="flex items-start justify-between gap-3 mb-3">
              <span class="inline-flex items-center px-2.5 py-1 text-[10px] sm:text-xs font-bold rounded-full uppercase tracking-wide"
                    style="background: {{ $bc['light'] }}; color: {{ $bc['text'] }};">
                {{ $offer->bank_name }}
              </span>
              <div class="flex items-center gap-1 shrink-0">
                <span class="text-3xl sm:text-4xl font-black leading-none" style="color: {{ $bc['bg'] }};">
                  {{ $offer->discount_percent ? preg_replace('/[^0-9.]/', '', $offer->discount_percent) : '–' }}
                </span>
                @if ($offer->discount_percent)
                  <div class="flex flex-col -space-y-0.5">
                    <span class="text-xs font-bold" style="color: {{ $bc['bg'] }};">%</span>
                    <span class="text-[9px] font-semibold text-gray-400 uppercase">off</span>
                  </div>
                @endif
              </div>
            </div>
            <!-- Merchant name -->
            <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100 mb-1.5 line-clamp-2 leading-snug">{{ $offer->merchant }}</h3>
            <!-- Description -->
            @if ($offer->discount_description)
              <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed">{{ mb_substr($offer->discount_description, 0, 120) }}@if (mb_strlen($offer->discount_description) > 120)…@endif</p>
            @endif
            <!-- Footer: category + validity -->
            <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100 dark:border-gray-700">
              @if ($offer->category)
                <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-xs text-gray-500 dark:text-gray-400 capitalize">
                  <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $bc['bg'] }};"></span>
                  {{ $offer->category }}
                </span>
              @else
                <span></span>
              @endif
              @if ($offer->valid_until)
                <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs text-gray-400">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                  {{ $offer->valid_until }}
                </span>
              @endif
            </div>
          </div>
        </button>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Banks section moved to below hero -->

  <!-- ========== CATEGORIES ========== -->
  @if (!empty($categories))
  @php
    $catStyles = [
      'dining'          => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.379a48.474 48.474 0 00-6-.371c-2.032 0-4.034.126-6 .371m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.169c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12"/>', 'color' => 'text-orange-600 dark:text-orange-400', 'bg' => 'bg-orange-50 dark:bg-orange-500/10'],
      'grocery'         => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>', 'color' => 'text-green-600 dark:text-green-400', 'bg' => 'bg-green-50 dark:bg-green-500/10'],
      'travel'          => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>', 'color' => 'text-blue-600 dark:text-blue-400', 'bg' => 'bg-blue-50 dark:bg-blue-500/10'],
      'fashion'         => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>', 'color' => 'text-pink-600 dark:text-pink-400', 'bg' => 'bg-pink-50 dark:bg-pink-500/10'],
      'electronics'     => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>', 'color' => 'text-violet-600 dark:text-violet-400', 'bg' => 'bg-violet-50 dark:bg-violet-500/10'],
      'health'          => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>', 'color' => 'text-red-600 dark:text-red-400', 'bg' => 'bg-red-50 dark:bg-red-500/10'],
      'fuel'            => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z"/>', 'color' => 'text-amber-600 dark:text-amber-400', 'bg' => 'bg-amber-50 dark:bg-amber-500/10'],
      'jewellery'       => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/>', 'color' => 'text-cyan-600 dark:text-cyan-400', 'bg' => 'bg-cyan-50 dark:bg-cyan-500/10'],
      'automotive'      => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0H6.75m11.25 0h2.625c.621 0 1.125-.504 1.125-1.125v-4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v4.875c0 .621.504 1.125 1.125 1.125"/>', 'color' => 'text-slate-600 dark:text-slate-400', 'bg' => 'bg-slate-50 dark:bg-slate-500/10'],
      'supermarket'     => ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.15c0 .415.336.75.75.75z"/>', 'color' => 'text-emerald-600 dark:text-emerald-400', 'bg' => 'bg-emerald-50 dark:bg-emerald-500/10'],
    ];
    $defaultCat = ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>', 'color' => 'text-gray-600 dark:text-gray-400', 'bg' => 'bg-gray-50 dark:bg-gray-500/10'];
  @endphp
  <section id="categories" class="px-4 sm:px-6 py-12 sm:py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-6xl mx-auto">
      <div class="flex items-end justify-between mb-8 sm:mb-12">
        <div>
          <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold">Browse by Category</h2>
          <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 mt-2">Find the perfect deal for what you actually need</p>
        </div>
        <a href="{{ url('/merchants') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-brand-600 dark:text-brand-400 hover:text-brand-700 transition">
          View all
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        @foreach ($categories as $cat)
        @php $cs = $catStyles[strtolower($cat->category)] ?? $defaultCat; @endphp
        <a href="{{ url('/merchants?category=' . urlencode($cat->category)) }}"
           class="group flex items-center gap-3 sm:gap-4 p-3 sm:p-4 bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-brand-300 dark:hover:border-brand-500 hover:shadow-lg hover:shadow-brand-500/5 transition-all duration-300">
          <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl {{ $cs['bg'] }} flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-5 h-5 sm:w-5.5 sm:h-5.5 {{ $cs['color'] }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $cs['icon'] !!}</svg>
          </div>
          <div class="min-w-0">
            <div class="text-sm font-semibold text-gray-900 dark:text-gray-100 capitalize truncate group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">{{ $cat->category }}</div>
            <div class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $cat->offer_count }} {{ $cat->offer_count == 1 ? 'offer' : 'offers' }}</div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- ========== CTA ========== -->
  <section class="px-4 sm:px-6 py-8 sm:py-12">
    <div class="max-w-3xl mx-auto bg-gradient-to-r from-brand-600 to-brand-700 rounded-2xl px-6 py-6 sm:px-10 sm:py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-white shadow-lg shadow-brand-500/15">
      <div class="text-center sm:text-left">
        <h2 class="text-lg sm:text-xl font-bold">Stop Missing Out on Discounts</h2>
        <p class="text-sm text-brand-100 mt-1">We scan {{ $stats['banks'] }} bank websites daily so you don't have to.</p>
      </div>
      <a href="#search" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-gray-100 text-brand-700 font-semibold rounded-full text-sm transition shadow shrink-0">
        Start Searching
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
      </a>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer class="border-t border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 sm:gap-6">

        <!-- Brand column -->
        <div class="col-span-2 sm:col-span-1 text-center sm:text-left">
          <div class="flex items-center gap-2 mb-3 justify-center sm:justify-start">
            <div class="w-8 h-8 rounded-xl bg-brand-500 flex items-center justify-center">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h2m4 0h4M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <span class="text-lg font-extrabold">CardDeals<span class="text-brand-500">.LK</span></span>
          </div>
          <p class="text-brand-600 dark:text-brand-400 text-sm font-semibold mb-2">Save Smarter</p>
          <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-5">All your bank card deals, one place. Compare credit cards from {{ $stats['banks'] }} banks. Free, independent, and updated daily.</p>
          <div class="flex items-center gap-2 justify-center sm:justify-start">
            <a href="#" class="w-8 h-8 rounded-full border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-400 hover:text-brand-500 hover:border-brand-400 transition">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <a href="#" class="w-8 h-8 rounded-full border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-400 hover:text-brand-500 hover:border-brand-400 transition">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
            </a>
            <a href="#" class="w-8 h-8 rounded-full border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-400 hover:text-brand-500 hover:border-brand-400 transition">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
            <a href="#" class="w-8 h-8 rounded-full border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-400 hover:text-brand-500 hover:border-brand-400 transition">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
          </div>
        </div>

        <!-- Categories column -->
        <div class="text-center sm:text-left">
          <h4 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Categories</h4>
          <ul class="space-y-2.5">
            <li><a href="/merchants?category=dining" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Dining Offers</a></li>
            <li><a href="/merchants?category=grocery" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Grocery Deals</a></li>
            <li><a href="/merchants?category=fuel" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Fuel Cashback</a></li>
            <li><a href="/merchants?category=travel" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Travel Rewards</a></li>
            <li><a href="/merchants?category=fashion" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Fashion & Style</a></li>
            <li><a href="/merchants?category=health" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Health & Wellness</a></li>
          </ul>
        </div>

        <!-- Top Banks column -->
        <div class="text-center sm:text-left">
          <h4 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Top Banks</h4>
          <ul class="space-y-2.5">
            @foreach($banks as $bank)
              <li><a href="/merchants?bank={{ $bank->slug }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">{{ $bank->name }}</a></li>
            @endforeach
          </ul>
        </div>

        <!-- Quick Links column -->
        <div class="col-span-2 sm:col-span-1 text-center sm:text-left">
          <h4 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Quick Links</h4>
          <ul class="space-y-2.5">
            <li><a href="/" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Home</a></li>
            <li><a href="/merchants" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">All Merchants</a></li>
            <li><a href="/compare" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Compare Cards</a></li>
            <li><a href="#offers" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Top Offers</a></li>
            <li><a href="#categories" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Categories</a></li>
          </ul>
        </div>

      </div>

      <!-- Bottom bar -->
      <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs text-gray-400 dark:text-gray-500">&copy; 2026 CardDeals.LK. All rights reserved.</p>
        <p class="text-xs text-gray-400 dark:text-gray-500">Data sourced from {{ $stats['banks'] }} Sri Lankan banks &middot; Updated daily</p>
      </div>
    </div>
  </footer>

  <!-- ========== OFFER DETAIL MODAL ========== -->
  <div id="offerModal" class="hidden fixed inset-0 z-[100] items-center justify-center p-4" role="dialog" aria-modal="true">
    <div id="modalBackdrop" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="relative bg-white dark:bg-gray-900 rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
      <!-- Header -->
      <div class="sticky top-0 bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 rounded-t-3xl px-6 py-4 flex items-center justify-between">
        <span id="modalBank" class="inline-flex items-center px-3 py-1 bg-brand-50 text-brand-700 text-xs font-bold rounded-full uppercase tracking-wide"></span>
        <button onclick="closeOfferModal()" class="w-9 h-9 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Body -->
      <div class="p-6">
        <div class="flex items-start justify-between gap-4 mb-6">
          <div class="flex-1 min-w-0">
            <h2 id="modalMerchant" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 leading-tight"></h2>
            <p id="modalCategory" class="text-sm text-gray-500 dark:text-gray-400 mt-2 capitalize"></p>
          </div>
          <div id="modalDiscount" class="shrink-0 text-5xl font-black text-brand-500"></div>
        </div>

        <div id="modalDescriptionWrap" class="hidden mb-6">
          <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Offer details</h3>
          <p id="modalDescription" class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line"></p>
        </div>

        <div id="modalConditionsWrap" class="hidden mb-6">
          <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Terms &amp; conditions</h3>
          <p id="modalConditions" class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed whitespace-pre-line"></p>
        </div>

        <div id="modalCardsWrap" class="hidden mb-6">
          <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Eligible cards</h3>
          <p id="modalCards" class="text-sm text-gray-700 dark:text-gray-300"></p>
        </div>

        <!-- Validity dates -->
        <div class="grid grid-cols-2 gap-3 mb-6">
          <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium mb-1">Valid from</div>
            <div id="modalValidFrom" class="text-sm font-semibold text-gray-900 dark:text-gray-100">—</div>
          </div>
          <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium mb-1">Valid until</div>
            <div id="modalValidUntil" class="text-sm font-semibold text-gray-900 dark:text-gray-100">—</div>
          </div>
        </div>

        <!-- Source link -->
        <a id="modalSourceLink" href="#" target="_blank" rel="noopener"
           class="hidden w-full justify-center items-center gap-2 px-6 py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-2xl transition">
          View on bank's website
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
          </svg>
        </a>
      </div>
    </div>
  </div>

  <script>
    // ========== SCROLL-MORPH HERO ANIMATION ==========
    (function() {
      const hero = document.getElementById('heroMorph');
      const deck = document.getElementById('morphDeck');
      if (!hero || !deck) return;

      const cards = Array.from(deck.querySelectorAll('.morph-card'));
      const total = cards.length;
      if (total === 0) return;

      const introText = document.getElementById('morphIntroText');
      const mainContent = document.getElementById('morphMainContent');
      const scrollDot = document.getElementById('scrollDot');

      // State
      let phase = 'scatter'; // scatter → line → circle → (scroll morph to arc)
      let morphProgress = 0; // 0 = circle, 1 = bottom arc
      let mouseX = 0;
      let containerW = hero.offsetWidth;
      let containerH = hero.offsetHeight;

      // Lerp helper
      const lerp = (a, b, t) => a * (1 - t) + b * t;

      // Random scatter positions
      const scatterPos = cards.map(() => ({
        x: (Math.random() - 0.5) * 1200,
        y: (Math.random() - 0.5) * 800,
        rot: (Math.random() - 0.5) * 180,
        scale: 0.5,
        opacity: 0,
      }));

      // Compute circle position for card i
      function circlePos(i) {
        const isMobile = containerW < 640;
        const isTablet = containerW < 1024;
        const radius = isMobile ? Math.min(containerW * 0.44, 220) : isTablet ? Math.min(containerW * 0.34, 320) : Math.min(containerH * 0.42, 350);
        const angle = (i / total) * 360 - 90; // start from top
        const rad = angle * Math.PI / 180;
        return {
          x: Math.cos(rad) * radius,
          y: Math.sin(rad) * radius,
          rot: angle + 90,
          scale: isMobile ? 0.7 : 1,
          opacity: 1,
        };
      }

      // Compute bottom arc position for card i
      function arcPos(i) {
        const isMobile = containerW < 640;
        const arcRadius = Math.min(containerW, containerH * 1.5) * (isMobile ? 1.2 : 1.0);
        const apexY = containerH * (isMobile ? 0.30 : 0.22);
        const centerY = apexY + arcRadius;
        const spreadAngle = isMobile ? 90 : 120;
        const startAngle = -90 - spreadAngle / 2;
        const step = spreadAngle / (total - 1 || 1);
        const ang = startAngle + i * step;
        const rad = ang * Math.PI / 180;
        return {
          x: Math.cos(rad) * arcRadius + mouseX * 0.3,
          y: Math.sin(rad) * arcRadius + centerY,
          rot: ang + 90,
          scale: isMobile ? 1.3 : 1.6,
          opacity: 1,
        };
      }

      // Apply transforms
      function render() {
        cards.forEach((card, i) => {
          let target;

          if (phase === 'scatter') {
            target = scatterPos[i];
          } else if (phase === 'line') {
            const isMobile = containerW < 640;
            const spacing = isMobile ? 50 : 80;
            const totalW = total * spacing;
            target = {
              x: i * spacing - totalW / 2 + spacing / 2,
              y: 0,
              rot: 0,
              scale: 1,
              opacity: 1,
            };
          } else {
            // circle → arc morph
            const c = circlePos(i);
            const a = arcPos(i);
            target = {
              x: lerp(c.x, a.x, morphProgress),
              y: lerp(c.y, a.y, morphProgress),
              rot: lerp(c.rot, a.rot, morphProgress),
              scale: lerp(c.scale, a.scale, morphProgress),
              opacity: 1,
            };
          }

          card.style.transform = `translate(${target.x}px, ${target.y}px) rotate(${target.rot}deg) scale(${target.scale})`;
          card.style.opacity = target.opacity;
          card.style.zIndex = Math.round(target.y + 500);
        });

        // Text transitions
        if (introText && mainContent) {
          if (phase === 'circle' || phase === 'arc') {
            const introOp = Math.max(0, 1 - morphProgress * 3);
            introText.style.opacity = introOp;
            introText.style.transform = `translateY(${-morphProgress * 30}px)`;

            const mainOp = Math.max(0, Math.min(1, (morphProgress - 0.3) / 0.4));
            mainContent.style.opacity = mainOp;
            mainContent.style.transform = `translateY(${lerp(20, 0, mainOp)}px)`;
          }
        }

        // Scroll dot
        if (scrollDot) {
          scrollDot.style.transform = `translateY(${morphProgress * 20}px)`;
        }
      }

      // Intro sequence: scatter → line → circle
      setTimeout(() => { phase = 'line'; render(); }, 400);
      setTimeout(() => { phase = 'circle'; render(); }, 2000);

      // Smooth spring-like animation loop
      let currentCards = cards.map(() => ({ x:0, y:0, rot:0, scale:1, opacity:0 }));
      let animFrame;

      function smoothRender() {
        cards.forEach((card, i) => {
          let target;
          if (phase === 'scatter') {
            target = scatterPos[i];
          } else if (phase === 'line') {
            const isMobile = containerW < 640;
            const spacing = isMobile ? 50 : 80;
            const totalW = total * spacing;
            target = { x: i * spacing - totalW / 2 + spacing / 2, y: 0, rot: 0, scale: 1, opacity: 1 };
          } else {
            const c = circlePos(i);
            const a = arcPos(i);
            target = {
              x: lerp(c.x, a.x, morphProgress),
              y: lerp(c.y, a.y, morphProgress),
              rot: lerp(c.rot, a.rot, morphProgress),
              scale: lerp(c.scale, a.scale, morphProgress),
              opacity: 1,
            };
          }

          const cur = currentCards[i];
          const ease = 0.08;
          cur.x += (target.x - cur.x) * ease;
          cur.y += (target.y - cur.y) * ease;
          cur.rot += (target.rot - cur.rot) * ease;
          cur.scale += (target.scale - cur.scale) * ease;
          cur.opacity += (target.opacity - cur.opacity) * ease;

          card.style.transform = `translate(${cur.x}px, ${cur.y}px) rotate(${cur.rot}deg) scale(${cur.scale})`;
          card.style.opacity = cur.opacity;
          card.style.zIndex = Math.round(cur.y + 500);
        });

        // Text transitions
        if (introText && mainContent && (phase === 'circle' || phase === 'arc')) {
          const introOp = Math.max(0, 1 - morphProgress * 3);
          introText.style.opacity = introOp;
          introText.style.transform = `translateY(${-morphProgress * 30}px)`;

          const mainOp = Math.max(0, Math.min(1, (morphProgress - 0.3) / 0.4));
          mainContent.style.opacity = mainOp;
          mainContent.style.transform = `translateY(${lerp(20, 0, mainOp)}px)`;
        }

        if (scrollDot) scrollDot.style.transform = `translateY(${morphProgress * 20}px)`;

        animFrame = requestAnimationFrame(smoothRender);
      }
      animFrame = requestAnimationFrame(smoothRender);

      // Scroll handling — morph circle to arc
      let scrollAccum = 0;
      const MAX_SCROLL = 600;

      hero.addEventListener('wheel', (e) => {
        // Only capture scroll when hero is in view
        const rect = hero.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > window.innerHeight) return;

        if (phase !== 'circle' && phase !== 'arc') return;

        // If fully morphed and scrolling down, let page scroll naturally
        if (morphProgress >= 1 && e.deltaY > 0) return;
        // If at top and scrolling up, let page scroll naturally
        if (morphProgress <= 0 && e.deltaY < 0) return;

        e.preventDefault();
        scrollAccum = Math.min(MAX_SCROLL, Math.max(0, scrollAccum + e.deltaY));
        morphProgress = scrollAccum / MAX_SCROLL;
        phase = morphProgress > 0 ? 'arc' : 'circle';
      }, { passive: false });

      // Touch support
      let touchY = 0;
      hero.addEventListener('touchstart', (e) => { touchY = e.touches[0].clientY; }, { passive: true });
      hero.addEventListener('touchmove', (e) => {
        if (phase !== 'circle' && phase !== 'arc') return;
        const dy = touchY - e.touches[0].clientY;
        touchY = e.touches[0].clientY;
        if (morphProgress >= 1 && dy > 0) return;
        if (morphProgress <= 0 && dy < 0) return;
        scrollAccum = Math.min(MAX_SCROLL, Math.max(0, scrollAccum + dy));
        morphProgress = scrollAccum / MAX_SCROLL;
        phase = morphProgress > 0 ? 'arc' : 'circle';
      }, { passive: true });

      // Mouse parallax
      hero.addEventListener('mousemove', (e) => {
        const rect = hero.getBoundingClientRect();
        mouseX = ((e.clientX - rect.left) / rect.width * 2 - 1) * 60;
      });

      // Resize
      window.addEventListener('resize', () => {
        containerW = hero.offsetWidth;
        containerH = hero.offsetHeight;
      });
    })();

    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const resultsSection = document.getElementById('results');
    const resultsGrid = document.getElementById('resultsGrid');
    const resultsMeta = document.getElementById('resultsMeta');

    async function doSearch() {
      const q = searchInput.value.trim();
      if (!q) return;

      searchBtn.disabled = true;
      searchBtn.innerHTML = 'Searching...';

      try {
        const res = await fetch(`/api/search?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        renderResults(data);
      } catch (e) {
        resultsGrid.innerHTML = `<p class="w-full text-center text-red-500 py-8">Search failed. Please try again.</p>`;
      } finally {
        searchBtn.disabled = false;
        searchBtn.innerHTML = 'Search <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>';
      }
    }

    function scrollToResults() {
      requestAnimationFrame(() => {
        const navHeight = document.querySelector('nav').offsetHeight;
        const y = resultsSection.getBoundingClientRect().top + window.pageYOffset - navHeight - 20;
        window.scrollTo({ top: y, behavior: 'smooth' });
      });
    }

    function renderResults(data) {
      resultsSection.classList.remove('hidden');

      if (!data.results || data.results.length === 0) {
        resultsMeta.textContent = `No active offers found for "${data.query}"`;
        const suggestions = data.suggestions || [];
        const suggestionsHtml = suggestions.length > 0
          ? `
            <div class="mt-6">
              <p class="text-sm text-gray-600 mb-3">Did you mean:</p>
              <div class="flex flex-wrap gap-2 justify-center">
                ${suggestions.map(s => `
                  <button onclick="quickSearch('${escapeHtml(s).replace(/'/g, "\\'")}')"
                    class="px-4 py-2 bg-brand-50 hover:bg-brand-100 text-brand-700 text-sm font-semibold rounded-full border border-brand-200 transition">
                    ${escapeHtml(s)}
                  </button>
                `).join('')}
              </div>
            </div>`
          : `
            <p class="text-gray-500 mt-3">Try popular merchants like "Keells", "Cinnamon", or "Arpico".</p>`;

        resultsGrid.innerHTML = `
          <div class="w-full text-center py-16">
            <div class="text-6xl mb-4">🔍</div>
            <p class="text-gray-700 font-semibold text-lg">We couldn't find "${escapeHtml(data.query)}" in our data.</p>
            <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
              We only track shops with active credit card promotions from our 6 partner banks.
              If this shop isn't listed, no bank is currently offering a discount there.
            </p>
            ${suggestionsHtml}
          </div>`;
        scrollToResults();
        return;
      }

      resultsMeta.textContent = `Found ${data.count} offer${data.count > 1 ? 's' : ''} for "${data.query}"`;

      resultsGrid.innerHTML = data.results.map((r, idx) => `
        <button type="button" data-result-idx="${idx}"
          class="result-card text-left w-full md:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)] bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6 hover:shadow-xl hover:border-brand-200 hover:-translate-y-1 transition-all duration-200 group">
          <div class="flex items-start justify-between mb-4">
            <span class="inline-flex items-center px-3 py-1 bg-brand-50 text-brand-700 text-xs font-bold rounded-full uppercase tracking-wide">
              ${escapeHtml(r.bank_name)}
            </span>
            <span class="text-3xl font-black text-brand-500 group-hover:scale-110 transition">
              ${escapeHtml(r.discount_percent || '–')}
            </span>
          </div>
          <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-2">${escapeHtml(r.merchant)}</h3>
          ${r.discount_description ? `<p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3">${escapeHtml(r.discount_description.substring(0, 180))}${r.discount_description.length > 180 ? '…' : ''}</p>` : ''}
          ${r.valid_until ? `<div class="mt-5 pt-4 border-t border-gray-100 text-xs text-gray-500">Valid until ${r.valid_until}</div>` : ''}
        </button>
      `).join('');

      // Store the raw result data for modal access, then wire up clicks
      window._currentResults = data.results;
      resultsGrid.querySelectorAll('.result-card').forEach(btn => {
        btn.addEventListener('click', () => {
          const idx = parseInt(btn.dataset.resultIdx, 10);
          openOfferModal(window._currentResults[idx]);
        });
      });

      scrollToResults();
    }

    function escapeHtml(str) {
      if (str == null) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function quickSearch(term) {
      searchInput.value = term;
      doSearch();
    }

    function clearSearch() {
      searchInput.value = '';
      resultsSection.classList.add('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    searchBtn.addEventListener('click', doSearch);
    searchInput.addEventListener('keypress', e => {
      if (e.key === 'Enter') doSearch();
    });

    // ========== OFFER DETAIL MODAL ==========
    const modal = document.getElementById('offerModal');
    const backdrop = document.getElementById('modalBackdrop');

    function openOfferModal(offer) {
      if (!offer) return;
      document.getElementById('modalBank').textContent = offer.bank_name || '—';
      document.getElementById('modalMerchant').textContent = offer.merchant || '';
      document.getElementById('modalDiscount').textContent = offer.discount_percent || '—';

      const category = document.getElementById('modalCategory');
      category.textContent = offer.category ? '📂 ' + offer.category : '';

      // Description
      const descWrap = document.getElementById('modalDescriptionWrap');
      const descEl = document.getElementById('modalDescription');
      if (offer.discount_description && offer.discount_description.trim()) {
        descEl.textContent = offer.discount_description;
        descWrap.classList.remove('hidden');
      } else {
        descWrap.classList.add('hidden');
      }

      // Conditions
      const condWrap = document.getElementById('modalConditionsWrap');
      const condEl = document.getElementById('modalConditions');
      if (offer.conditions && offer.conditions.trim()) {
        condEl.textContent = offer.conditions;
        condWrap.classList.remove('hidden');
      } else {
        condWrap.classList.add('hidden');
      }

      // Eligible cards
      const cardsWrap = document.getElementById('modalCardsWrap');
      const cardsEl = document.getElementById('modalCards');
      if (offer.card_names && offer.card_names.trim()) {
        cardsEl.textContent = offer.card_names;
        cardsWrap.classList.remove('hidden');
      } else {
        cardsWrap.classList.add('hidden');
      }

      // Validity
      document.getElementById('modalValidFrom').textContent = offer.valid_from || '—';
      document.getElementById('modalValidUntil').textContent = offer.valid_until || '—';

      // Source link
      const sourceLink = document.getElementById('modalSourceLink');
      if (offer.source_url) {
        sourceLink.href = offer.source_url;
        sourceLink.classList.remove('hidden');
        sourceLink.classList.add('flex');
      } else {
        sourceLink.classList.add('hidden');
        sourceLink.classList.remove('flex');
      }

      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.style.overflow = 'hidden';
    }

    function closeOfferModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.style.overflow = '';
    }

    backdrop.addEventListener('click', closeOfferModal);
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeOfferModal();
    });

    // Wire up server-rendered top offer cards (they already have data-offer attr)
    document.querySelectorAll('.offer-card[data-offer]').forEach(card => {
      card.addEventListener('click', () => {
        try {
          const offer = JSON.parse(card.dataset.offer);
          openOfferModal(offer);
        } catch (e) {
          console.error('Failed to parse offer data', e);
        }
      });
    });

    // Mega deals slider navigation
    const megaTrack = document.getElementById('megaDealsTrack');
    const megaDots = document.querySelectorAll('.mega-dot');
    const megaCards = document.querySelectorAll('.mega-card');

    function scrollMegaDeals(direction) {
      if (!megaTrack) return;
      const card = megaTrack.querySelector('.mega-card');
      const cardWidth = card ? card.offsetWidth + 16 : 320;
      megaTrack.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
    }

    // Dot click scrolls to card
    megaDots.forEach(dot => {
      dot.addEventListener('click', () => {
        const idx = parseInt(dot.dataset.index);
        const card = megaCards[idx];
        if (card && megaTrack) {
          const trackRect = megaTrack.getBoundingClientRect();
          const cardRect = card.getBoundingClientRect();
          megaTrack.scrollBy({ left: cardRect.left - trackRect.left - 16, behavior: 'smooth' });
        }
      });
    });

    // Update active dot on scroll
    if (megaTrack) {
      let scrollTimeout;
      megaTrack.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
          const trackRect = megaTrack.getBoundingClientRect();
          const trackCenter = trackRect.left + trackRect.width * 0.3;
          let closest = 0;
          let closestDist = Infinity;
          megaCards.forEach((card, i) => {
            const cardRect = card.getBoundingClientRect();
            const dist = Math.abs(cardRect.left - trackRect.left);
            if (dist < closestDist) { closestDist = dist; closest = i; }
          });
          megaDots.forEach((dot, i) => {
            if (i === closest) {
              dot.classList.add('bg-brand-500', 'w-6');
              dot.classList.remove('bg-gray-300', 'dark:bg-gray-600');
            } else {
              dot.classList.remove('bg-brand-500', 'w-6');
              dot.classList.add('bg-gray-300', 'dark:bg-gray-600');
            }
          });
        }, 50);
      });
    }

    // Auto-search if ?q= provided in URL (e.g. clicked from merchants page)
    const urlParams = new URLSearchParams(window.location.search);
    const initialQuery = urlParams.get('q');
    if (initialQuery) {
      searchInput.value = initialQuery;
      doSearch();
    }

    // ========== HAMBURGER MOBILE MENU ==========
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const hamburgerIcon = document.getElementById('hamburgerIcon');
    const hamburgerCloseIcon = document.getElementById('hamburgerCloseIcon');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileSearchInput = document.getElementById('mobileSearchInput');
    const mobileSearchBtn = document.getElementById('mobileSearchBtn');

    let mobileMenuOpen = false;
    hamburgerBtn.addEventListener('click', () => {
      mobileMenuOpen = !mobileMenuOpen;
      mobileMenu.classList.toggle('hidden', !mobileMenuOpen);
      hamburgerIcon.classList.toggle('hidden', mobileMenuOpen);
      hamburgerCloseIcon.classList.toggle('hidden', !mobileMenuOpen);
    });

    // Close mobile menu when a nav link is clicked
    document.querySelectorAll('.mobile-nav-link').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenuOpen = false;
        mobileMenu.classList.add('hidden');
        hamburgerIcon.classList.remove('hidden');
        hamburgerCloseIcon.classList.add('hidden');
      });
    });

    // Mobile search triggers main search
    function doMobileSearch() {
      searchInput.value = mobileSearchInput.value;
      mobileMenuOpen = false;
      mobileMenu.classList.add('hidden');
      hamburgerIcon.classList.remove('hidden');
      hamburgerCloseIcon.classList.add('hidden');
      doSearch();
    }
    mobileSearchBtn.addEventListener('click', doMobileSearch);
    mobileSearchInput.addEventListener('keypress', e => { if (e.key === 'Enter') doMobileSearch(); });

    // Sync mobile search input with hero search
    searchInput.addEventListener('input', () => { mobileSearchInput.value = searchInput.value; });

    // ========== NAV MINI SEARCH (desktop only) — appears when hero search scrolls out of view ==========
    const navSearch = document.getElementById('navSearch');
    const navSearchInput = document.getElementById('navSearchInput');
    const navSearchBtn = document.getElementById('navSearchBtn');
    const heroSearchBar = document.getElementById('search');

    // Sync: keep desktop inputs in sync
    searchInput.addEventListener('input', () => { navSearchInput.value = searchInput.value; });
    navSearchInput.addEventListener('input', () => { searchInput.value = navSearchInput.value; });

    // Desktop nav search triggers same search
    function doNavSearch() {
      searchInput.value = navSearchInput.value;
      doSearch();
    }
    navSearchBtn.addEventListener('click', doNavSearch);
    navSearchInput.addEventListener('keypress', e => { if (e.key === 'Enter') doNavSearch(); });

    // Only show desktop mini search on md+ screens
    const isMd = () => window.matchMedia('(min-width: 768px)').matches;

    const searchObserver = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          navSearch.classList.add('hidden');
          navSearch.classList.remove('flex');
        } else if (isMd()) {
          navSearchInput.value = searchInput.value;
          navSearch.classList.remove('hidden');
          navSearch.classList.add('flex');
        }
      },
      { threshold: 0, rootMargin: '-80px 0px 0px 0px' }
    );
    searchObserver.observe(heroSearchBar);

    // Hide desktop mini search if window resized below md
    window.addEventListener('resize', () => {
      if (!isMd()) {
        navSearch.classList.add('hidden');
        navSearch.classList.remove('flex');
      }
    });
  </script>
</body>
</html>
