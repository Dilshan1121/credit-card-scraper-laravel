<?php
$keep_params = [];
if ($active_bank && $active_bank !== 'all') { $keep_params[] = 'bank=' . urlencode($active_bank); }
if ($active_search) { $keep_params[] = 'q=' . urlencode($active_search); }
$extra      = $keep_params ? '&' . implode('&', $keep_params) : '';
$extra_only = $keep_params ? '?' . implode('&', $keep_params) : '';

$clear_bank_params = [];
if ($active_category && $active_category !== 'all') { $clear_bank_params[] = 'category=' . urlencode($active_category); }
if ($active_search) { $clear_bank_params[] = 'q=' . urlencode($active_search); }
$clear_bank_url = '/merchants' . ($clear_bank_params ? '?' . implode('&', $clear_bank_params) : '');

$bankColors = [
  'combank' => '#003B7A', 'sampath' => '#E3000F', 'hnb' => '#00529B',
  'boc' => '#003DA5', 'ndb' => '#004A97', 'peoples' => '#D22B2B',
  'hsbc' => '#DB0011', 'seylan' => '#0074C8',
];

$catIcons = [
  'dining' => 'M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.379a48.474 48.474 0 00-6-.371c-2.032 0-4.034.126-6 .371m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.169c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12',
  'grocery' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
  'travel' => 'M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5',
  'fashion' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
  'electronics' => 'M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3',
  'health' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z',
  'fuel' => 'M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z',
  'jewellery' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
  'automotive' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0H6.75m11.25 0h2.625c.621 0 1.125-.504 1.125-1.125v-4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v4.875c0 .621.504 1.125 1.125 1.125',
];
$defaultIcon = 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z';
$catColors = [
  'dining' => 'text-orange-500 bg-orange-50 dark:bg-orange-500/10',
  'grocery' => 'text-green-500 bg-green-50 dark:bg-green-500/10',
  'travel' => 'text-blue-500 bg-blue-50 dark:bg-blue-500/10',
  'fashion' => 'text-pink-500 bg-pink-50 dark:bg-pink-500/10',
  'electronics' => 'text-violet-500 bg-violet-50 dark:bg-violet-500/10',
  'health' => 'text-red-500 bg-red-50 dark:bg-red-500/10',
  'fuel' => 'text-amber-500 bg-amber-50 dark:bg-amber-500/10',
  'jewellery' => 'text-cyan-500 bg-cyan-50 dark:bg-cyan-500/10',
  'automotive' => 'text-slate-500 bg-slate-50 dark:bg-slate-500/10',
];
$defaultCatColor = 'text-gray-500 bg-gray-50 dark:bg-gray-500/10';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Merchants | CardDeals.LK</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script>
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
              50:  '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0',
              400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857',
            }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { scrollbar-width: none; }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .pill-scroll::-webkit-scrollbar { height: 3px; }
    .pill-scroll::-webkit-scrollbar-track { background: transparent; }
    .pill-scroll::-webkit-scrollbar-thumb { background: rgba(16,185,129,0.3); border-radius: 10px; }
  </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased transition-colors">

  <!-- ========== NAV ========== -->
  <nav class="sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-gray-950/80 border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-3 md:py-4 flex items-center justify-between gap-3">
      <a href="/" class="flex items-center gap-2 shrink-0">
        <div class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-brand-500 flex items-center justify-center">
          <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h2m4 0h4M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
        <span class="text-lg md:text-xl font-extrabold tracking-tight">CardDeals<span class="text-brand-500">.LK</span></span>
      </a>
      <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700 dark:text-gray-300">
        <a href="/" class="hover:text-brand-600 transition">Home</a>
        <a href="/merchants" class="text-brand-600 font-semibold">Merchants</a>
        <a href="/#offers" class="hover:text-brand-600 transition">Top Offers</a>
        <a href="/#banks" class="hover:text-brand-600 transition">Banks</a>
        <a href="/compare" class="hover:text-brand-600 transition">Compare</a>
      </div>
      <div class="flex items-center gap-2">
        <button onclick="toggleTheme()" aria-label="Toggle theme"
          class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-gray-200 dark:border-gray-700 hover:border-brand-400 flex items-center justify-center text-gray-700 dark:text-gray-300 transition">
          <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
          <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </button>
        <button id="hamburgerBtn" aria-label="Open menu"
          class="md:hidden w-9 h-9 rounded-full border border-gray-200 dark:border-gray-700 hover:border-brand-400 flex items-center justify-center text-gray-700 dark:text-gray-300 transition">
          <svg id="hamburgerIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
          <svg id="hamburgerCloseIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>
    <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 dark:border-gray-800 bg-white/95 dark:bg-gray-950/95 backdrop-blur-md">
      <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
        <a href="/" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">Home</a>
        <a href="/merchants" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-brand-600 bg-brand-50 dark:bg-brand-500/10">Merchants</a>
        <a href="/#offers" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">Top Offers</a>
        <a href="/#banks" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">Banks</a>
        <a href="/compare" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">Compare</a>
      </div>
    </div>
  </nav>
  <script>
    (function() {
      const btn = document.getElementById('hamburgerBtn'), icon = document.getElementById('hamburgerIcon'),
            closeIcon = document.getElementById('hamburgerCloseIcon'), menu = document.getElementById('mobileMenu');
      let open = false;
      btn.addEventListener('click', () => { open = !open; menu.classList.toggle('hidden', !open); icon.classList.toggle('hidden', open); closeIcon.classList.toggle('hidden', !open); });
    })();
  </script>

  <!-- ========== MAIN LAYOUT: Sidebar + Content ========== -->
  <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-0 lg:gap-8 px-4 sm:px-6 py-6 sm:py-8">

    <!-- ===== LEFT SIDEBAR (desktop) ===== -->
    <aside class="hidden lg:block w-[240px] shrink-0">
      <div class="sticky top-[80px] space-y-6">

        <!-- Search -->
        <form action="/merchants" method="get" id="sidebarForm">
          @if ($active_category && $active_category !== 'all')
            <input type="hidden" name="category" value="{{ $active_category }}">
          @endif
          @if ($active_bank && $active_bank !== 'all')
            <input type="hidden" name="bank" value="{{ $active_bank }}">
          @endif
          <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 focus-within:border-brand-500 rounded-xl px-3 transition-colors">
            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $active_search }}" placeholder="Search..."
              class="flex-1 min-w-0 py-2.5 text-sm bg-transparent outline-none placeholder:text-gray-400"/>
          </div>
        </form>

        <!-- Categories -->
        <div>
          <h3 class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">Categories</h3>
          <div class="space-y-0.5">
            <a href="/merchants{{ $extra_only }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
               @if ($active_category === 'all') bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 font-semibold @else text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 @endif">
              <span>All Categories</span>
              <span class="text-xs text-gray-400">{{ array_sum(array_map(fn($c) => $c->offer_count, $categories)) }}</span>
            </a>
            @foreach ($categories as $cat)
              <a href="/merchants?category={{ $cat->category }}{{ $extra }}"
                 class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
                 @if ($active_category === $cat->category) bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 font-semibold @else text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 @endif">
                <span class="capitalize">{{ $cat->category }}</span>
                <span class="text-xs text-gray-400">{{ $cat->offer_count }}</span>
              </a>
            @endforeach
          </div>
        </div>

        <!-- Banks -->
        <div>
          <h3 class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">Banks</h3>
          <div class="space-y-0.5">
            @php
              $bankFilterBase = '/merchants';
              $bankFilterParams = [];
              if ($active_category && $active_category !== 'all') $bankFilterParams[] = 'category=' . urlencode($active_category);
              if ($active_search) $bankFilterParams[] = 'q=' . urlencode($active_search);
            @endphp
            <a href="{{ $bankFilterBase . ($bankFilterParams ? '?' . implode('&', $bankFilterParams) : '') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
               @if ($active_bank === 'all') bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 font-semibold @else text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 @endif">
              All Banks
            </a>
            @foreach ($banks as $b)
              @php
                $bParams = $bankFilterParams;
                $bParams[] = 'bank=' . urlencode($b->slug);
              @endphp
              <a href="{{ $bankFilterBase . '?' . implode('&', $bParams) }}"
                 class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
                 @if ($active_bank === $b->slug) bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 font-semibold @else text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 @endif">
                <span class="flex items-center gap-2">
                  <span class="w-2 h-2 rounded-full shrink-0" style="background: {{ $bankColors[$b->slug] ?? '#059669' }};"></span>
                  {{ $b->name }}
                </span>
                <span class="text-xs text-gray-400">{{ $b->offer_count }}</span>
              </a>
            @endforeach
          </div>
        </div>

        <!-- Sort -->
        <div>
          <h3 class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">Sort By</h3>
          <div class="space-y-0.5">
            @php
              $sortBase = '/merchants?';
              $sortParams = [];
              if ($active_category && $active_category !== 'all') $sortParams[] = 'category=' . urlencode($active_category);
              if ($active_bank && $active_bank !== 'all') $sortParams[] = 'bank=' . urlencode($active_bank);
              if ($active_search) $sortParams[] = 'q=' . urlencode($active_search);
              $sortQs = implode('&', $sortParams);
            @endphp
            @foreach (['popular' => 'Most Offers', 'discount' => 'Highest Discount', 'name' => 'Name (A-Z)', 'banks' => 'Most Banks'] as $val => $label)
              <a href="/merchants?{{ $sortQs }}{{ $sortQs ? '&' : '' }}sort={{ $val }}"
                 class="block px-3 py-2 rounded-lg text-sm transition
                 @if ($active_sort === $val) bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 font-semibold @else text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 @endif">
                {{ $label }}
              </a>
            @endforeach
          </div>
        </div>

      </div>
    </aside>

    <!-- ===== MOBILE FILTER BAR (below nav on mobile) ===== -->
    <div class="lg:hidden w-full mb-4">
      <form action="/merchants" method="get" class="space-y-3">
        @if ($active_category && $active_category !== 'all')
          <input type="hidden" name="category" value="{{ $active_category }}">
        @endif
        <!-- Search -->
        <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 focus-within:border-brand-500 rounded-xl px-3 transition-colors">
          <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input type="text" name="q" value="{{ $active_search }}" placeholder="Search merchants..."
            class="flex-1 min-w-0 py-2.5 text-sm bg-transparent outline-none placeholder:text-gray-400"/>
          <button class="px-3 py-1.5 bg-brand-500 text-white text-xs font-semibold rounded-lg">Go</button>
        </div>
        <!-- Bank + Sort row -->
        <div class="flex gap-2">
          <select name="bank" onchange="this.form.submit()"
            class="flex-1 appearance-none bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 outline-none">
            <option value="all" @if ($active_bank === 'all') selected @endif>All Banks</option>
            @foreach ($banks as $b)
              <option value="{{ $b->slug }}" @if ($active_bank === $b->slug) selected @endif>{{ $b->name }}</option>
            @endforeach
          </select>
          <select name="sort" onchange="this.form.submit()"
            class="flex-1 appearance-none bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 outline-none">
            <option value="popular"  @if ($active_sort === 'popular') selected @endif>Most offers</option>
            <option value="discount" @if ($active_sort === 'discount') selected @endif>Best discount</option>
            <option value="name"     @if ($active_sort === 'name') selected @endif>Name (A-Z)</option>
            <option value="banks"    @if ($active_sort === 'banks') selected @endif>Most banks</option>
          </select>
        </div>
      </form>
      <!-- Category pills (mobile) -->
      <div class="flex items-center gap-2 overflow-x-auto pill-scroll mt-3 pb-1">
        <a href="/merchants{{ $extra_only }}"
           class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition
           @if ($active_category === 'all') bg-brand-500 text-white @else bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 @endif">All</a>
        @foreach ($categories as $cat)
          <a href="/merchants?category={{ $cat->category }}{{ $extra }}"
             class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition capitalize
             @if ($active_category === $cat->category) bg-brand-500 text-white @else bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 @endif">{{ $cat->category }}</a>
        @endforeach
      </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="flex-1 min-w-0">
      <!-- Results count + active filters -->
      <div class="flex items-center justify-between mb-4 sm:mb-5">
        <div class="flex items-center gap-3 flex-wrap">
          <h1 class="text-lg sm:text-xl font-bold">
            @if ($active_category && $active_category !== 'all')
              <span class="capitalize">{{ $active_category }}</span>
            @else
              All Merchants
            @endif
          </h1>
          <span class="text-xs text-gray-400 dark:text-gray-500 font-medium bg-gray-100 dark:bg-gray-800 px-2.5 py-1 rounded-full">{{ count($merchants) }} results</span>
        </div>

        @if ($active_bank !== 'all' || $active_search)
        <div class="hidden sm:flex items-center gap-2">
          @if ($active_bank !== 'all')
            @foreach ($banks as $b)
              @if ($b->slug === $active_bank)
                <a href="{{ $clear_bank_url }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full border transition
                  bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:border-red-300 hover:text-red-500">
                  <span class="w-2 h-2 rounded-full" style="background: {{ $bankColors[$b->slug] ?? '#059669' }};"></span>
                  {{ $b->name }}
                  <svg class="w-3 h-3 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
              @endif
            @endforeach
          @endif
          @if ($active_search)
            <span class="inline-flex items-center px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-xs font-medium text-gray-500 rounded-full">"{{ $active_search }}"</span>
          @endif
        </div>
        @endif
      </div>

      <!-- Merchant Table -->
      @if (!empty($merchants))
      <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden">
        <!-- Table header (desktop) -->
        <div class="hidden sm:grid grid-cols-[1fr_100px_80px_80px] gap-4 px-5 py-3 bg-gray-50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-800 text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">
          <span>Merchant</span>
          <span class="text-center">Discount</span>
          <span class="text-center">Offers</span>
          <span class="text-center">Banks</span>
        </div>

        <!-- Rows -->
        <div class="divide-y divide-gray-50 dark:divide-gray-800/50">
          @foreach ($merchants as $i => $m)
          @php $cc = $catColors[strtolower($m->category ?? '')] ?? $defaultCatColor; @endphp
          <a href="/?q={{ urlencode($m->name) }}"
             class="group grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_100px_80px_80px] gap-3 sm:gap-4 items-center px-4 sm:px-5 py-3.5 sm:py-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
            <!-- Merchant info -->
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-lg {{ $cc }} flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $catIcons[strtolower($m->category ?? '')] ?? $defaultIcon }}"/></svg>
              </div>
              <div class="min-w-0">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors line-clamp-1">{{ $m->name }}</h3>
                @if ($m->category)
                  <span class="text-[11px] text-gray-400 dark:text-gray-500 capitalize">{{ $m->category }}</span>
                @endif
              </div>
            </div>

            <!-- Discount (desktop) -->
            <div class="hidden sm:flex justify-center">
              @if ($m->max_discount)
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400">
                  {{ $m->max_discount }}% off
                </span>
              @else
                <span class="text-xs text-gray-300 dark:text-gray-600">—</span>
              @endif
            </div>

            <!-- Offers (desktop) -->
            <div class="hidden sm:block text-center">
              <span class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $m->offer_count }}</span>
            </div>

            <!-- Banks (desktop) -->
            <div class="hidden sm:block text-center">
              <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">{{ $m->bank_count }}</span>
            </div>

            <!-- Mobile: discount + offers -->
            <div class="sm:hidden flex flex-col items-end gap-1 shrink-0">
              @if ($m->max_discount)
                <span class="text-xs font-bold text-brand-600 dark:text-brand-400">{{ $m->max_discount }}%</span>
              @endif
              <span class="text-[10px] text-gray-400">{{ $m->offer_count }} offer{{ $m->offer_count != 1 ? 's' : '' }}</span>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @else
        <div class="text-center py-20 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800">
          <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
          <p class="text-gray-700 dark:text-gray-300 font-bold text-lg mb-1">No merchants found</p>
          <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto">Try adjusting your filters or search query.</p>
          <a href="/merchants" class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-full transition text-sm">
            Clear all filters
          </a>
        </div>
      @endif
    </main>

  </div>

  <!-- ========== FOOTER ========== -->
  <footer class="border-t border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 mt-4">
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
          <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-5">All your bank card deals, one place. Compare credit cards from multiple banks. Free, independent, and updated daily.</p>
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
            @foreach($banks as $b)
              <li><a href="/merchants?bank={{ $b->slug }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">{{ $b->name }}</a></li>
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
            <li><a href="/#offers" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Top Offers</a></li>
            <li><a href="/#categories" class="text-sm text-gray-600 dark:text-gray-400 hover:text-brand-500 transition">Categories</a></li>
          </ul>
        </div>

      </div>

      <!-- Bottom bar -->
      <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs text-gray-400 dark:text-gray-500">&copy; 2026 CardDeals.LK. All rights reserved.</p>
        <p class="text-xs text-gray-400 dark:text-gray-500">Free, independent &middot; Updated daily</p>
      </div>
    </div>
  </footer>

</body>
</html>