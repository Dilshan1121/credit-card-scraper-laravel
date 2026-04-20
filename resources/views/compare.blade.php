@php
  $bankColors = [
    'combank' => ['from' => '#E01C24', 'to' => '#003B7A'],
    'sampath' => ['from' => '#E3000F', 'to' => '#F9A01B'],
    'hnb'     => ['from' => '#00529B', 'to' => '#E8B84B'],
    'boc'     => ['from' => '#003DA5', 'to' => '#FFD700'],
    'ndb'     => ['from' => '#004A97', 'to' => '#F7941D'],
    'peoples' => ['from' => '#D22B2B', 'to' => '#1A1A1A'],
    'hsbc'    => ['from' => '#DB0011', 'to' => '#1A1A1A'],
    'seylan'  => ['from' => '#0074C8', 'to' => '#00ADEF'],
  ];
  $defaultBc = ['from' => '#6b7280', 'to' => '#374151'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Compare Credit Cards | CardDeals.LK</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script>
    (function(){
      const s=localStorage.getItem('theme');
      if(s==='dark'||(!s&&window.matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark');
    })();
    window.toggleTheme=function(){const r=document.documentElement;const d=r.classList.toggle('dark');localStorage.setItem('theme',d?'dark':'light')};
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['Inter','system-ui','sans-serif']},colors:{brand:{50:'#ECFDF5',100:'#D1FAE5',200:'#A7F3D0',400:'#34D399',500:'#10B981',600:'#059669',700:'#047857'}}}}}
  </script>
  <style>
    body{font-family:'Inter',sans-serif}
    .scrollbar-hide::-webkit-scrollbar{display:none}.scrollbar-hide{scrollbar-width:none}
    .line-clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .card-row:hover .card-row-name{color:#059669}
    @keyframes slideUp{from{transform:translateY(20px);opacity:0}to{transform:translateY(0);opacity:1}}
    .animate-slideUp{animation:slideUp .3s ease-out}
  </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased transition-colors min-h-screen flex flex-col">

  <!-- ========== NAV ========== -->
  <nav class="sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-gray-950/80 border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-3 md:py-4 flex items-center justify-between gap-3">
      <a href="/" class="flex items-center gap-2 shrink-0">
        <div class="w-8 h-8 md:w-9 md:h-9 rounded-xl bg-brand-500 flex items-center justify-center">
          <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h2m4 0h4M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <span class="text-lg md:text-xl font-extrabold tracking-tight">CardDeals<span class="text-brand-500">.LK</span></span>
      </a>
      <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700 dark:text-gray-300">
        <a href="/" class="hover:text-brand-600 transition">Home</a>
        <a href="/merchants" class="hover:text-brand-600 transition">Merchants</a>
        <a href="/#offers" class="hover:text-brand-600 transition">Top Offers</a>
        <a href="/compare" class="text-brand-600 font-semibold">Compare</a>
      </div>
      <div class="flex items-center gap-2">
        <button onclick="toggleTheme()" aria-label="Toggle theme" class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-gray-200 dark:border-gray-700 hover:border-brand-400 flex items-center justify-center text-gray-700 dark:text-gray-300 transition">
          <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
          <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </button>
        <button id="hamburgerBtn" aria-label="Open menu" class="md:hidden w-9 h-9 rounded-full border border-gray-200 dark:border-gray-700 hover:border-brand-400 flex items-center justify-center text-gray-700 dark:text-gray-300 transition">
          <svg id="hamburgerIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
          <svg id="hamburgerCloseIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>
    <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 dark:border-gray-800 bg-white/95 dark:bg-gray-950/95 backdrop-blur-md">
      <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
        <a href="/" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">Home</a>
        <a href="/merchants" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">Merchants</a>
        <a href="/compare" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-brand-600 bg-brand-50 dark:bg-brand-500/10">Compare</a>
      </div>
    </div>
  </nav>
  <script>(function(){const b=document.getElementById('hamburgerBtn'),i=document.getElementById('hamburgerIcon'),c=document.getElementById('hamburgerCloseIcon'),m=document.getElementById('mobileMenu');let o=false;b.addEventListener('click',()=>{o=!o;m.classList.toggle('hidden',!o);i.classList.toggle('hidden',o);c.classList.toggle('hidden',!o)})})();</script>

  <!-- ========== CONTENT ========== -->
  <div class="flex-1">

    <!-- Header -->
    <div class="bg-gradient-to-b from-brand-50/60 to-transparent dark:from-brand-500/5 dark:to-transparent border-b border-gray-100 dark:border-gray-800">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-100 dark:bg-brand-500/15 text-brand-700 dark:text-brand-400 text-xs font-semibold mb-4">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
          Compare Tool
        </div>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight mb-2">Compare Credit Cards</h1>
        <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 max-w-lg mx-auto">Pick up to 3 cards from {{ $stats['banks'] }} banks to compare fees, rates and benefits side by side.</p>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

      <!-- Search + Bank filter -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-5">
        <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl px-3 flex-1 focus-within:border-brand-500 transition-colors">
          <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input id="cardSearch" type="text" placeholder="Search cards..." class="flex-1 py-2.5 text-sm bg-transparent outline-none placeholder:text-gray-400" oninput="filterCards()"/>
        </div>
        <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-hide pb-0.5">
          <button onclick="filterBank('all')" class="bank-tab shrink-0 px-3 py-2 text-xs font-semibold rounded-lg transition bg-brand-500 text-white" data-bank="all">All</button>
          @foreach($banks as $bank)
          <button onclick="filterBank('{{ $bank->slug }}')" class="bank-tab shrink-0 px-3 py-2 text-xs font-medium rounded-lg transition bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700" data-bank="{{ $bank->slug }}">{{ $bank->name }}</button>
          @endforeach
        </div>
      </div>

      <!-- Card list — compact rows -->
      <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden mb-6">
        <!-- Table header -->
        <div class="hidden sm:grid grid-cols-[1fr_100px_80px_80px_50px] gap-2 px-4 py-2.5 bg-gray-50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-800 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
          <span>Card</span>
          <span class="text-center">Network</span>
          <span class="text-center">Tier</span>
          <span class="text-center">Offers</span>
          <span></span>
        </div>

        <div id="cardList" class="divide-y divide-gray-50 dark:divide-gray-800/60 max-h-[420px] overflow-y-auto">
          @foreach($cards as $card)
            @php $bc = $bankColors[$card->bank_slug] ?? $defaultBc; @endphp
            <div
              class="card-row group grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_100px_80px_80px_50px] gap-2 sm:gap-3 items-center px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800/40 transition-colors cursor-pointer"
              data-card-id="{{ $card->id }}"
              data-bank="{{ $card->bank_slug }}"
              data-card-name="{{ $card->card_name }}"
              data-bank-name="{{ $card->bank_name }}"
              data-tier="{{ $card->tier }}"
              data-card-type="{{ $card->card_type }}"
              data-annual-fee="{{ $card->annual_fee }}"
              data-joining-fee="{{ $card->joining_fee }}"
              data-interest-rate="{{ $card->interest_rate }}"
              data-features='@json($card->features)'
              data-offer-count="{{ $card->offer_count }}"
              data-color-from="{{ $bc['from'] }}"
              data-color-to="{{ $bc['to'] }}"
              onclick="toggleCard(this)"
            >
              <!-- Card info -->
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-[26px] sm:w-12 sm:h-[30px] rounded-md shrink-0 flex items-center justify-center relative overflow-hidden" style="background: linear-gradient(135deg, {{ $bc['from'] }}, {{ $bc['to'] }});">
                  <div class="absolute -top-1 -right-1 w-4 h-4 bg-white/10 rounded-full"></div>
                  <div class="flex gap-[2px]">
                    @for($i=0;$i<4;$i++)<span class="w-[2px] h-[2px] bg-white/40 rounded-full"></span>@endfor
                  </div>
                </div>
                <div class="min-w-0">
                  <h3 class="card-row-name text-sm font-semibold line-clamp-2 leading-tight transition-colors">{{ $card->card_name }}</h3>
                  <span class="text-[10px] text-gray-400">{{ $card->bank_name }}</span>
                </div>
              </div>

              <!-- Network (desktop) -->
              <div class="hidden sm:block text-center text-xs text-gray-500 capitalize">{{ $card->card_type ?: '—' }}</div>

              <!-- Tier (desktop) -->
              <div class="hidden sm:block text-center text-xs text-gray-500 capitalize">{{ $card->tier ?: 'Standard' }}</div>

              <!-- Offers (desktop) -->
              <div class="hidden sm:flex justify-center">
                @if($card->offer_count > 0)
                  <span class="px-2 py-0.5 bg-brand-50 dark:bg-brand-500/10 text-brand-600 text-[11px] font-bold rounded-full">{{ $card->offer_count }}</span>
                @else
                  <span class="text-xs text-gray-300 dark:text-gray-600">—</span>
                @endif
              </div>

              <!-- Add button -->
              <div class="flex justify-end sm:justify-center">
                <div class="card-add-icon w-7 h-7 rounded-full border-2 border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-400 group-hover:border-brand-400 group-hover:text-brand-500 transition-colors shrink-0">
                  <svg class="w-3.5 h-3.5 plus-icon" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                  <svg class="w-3.5 h-3.5 check-icon hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </div>
              </div>

              <!-- Mobile meta -->
              <div class="sm:hidden flex items-center gap-2 shrink-0">
                @if($card->offer_count > 0)
                  <span class="text-[10px] font-bold text-brand-600">{{ $card->offer_count }} offers</span>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- ========== COMPARISON SECTION ========== -->
      <div id="compareSection" class="hidden animate-slideUp">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg sm:text-xl font-extrabold">Side-by-Side Comparison</h2>
          <div class="flex items-center gap-2">
            <button onclick="shareComparison()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-brand-600 border border-gray-200 dark:border-gray-700 rounded-lg transition">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/></svg>
              Share
            </button>
            <button onclick="clearAll()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 border border-gray-200 dark:border-gray-700 rounded-lg transition">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
              Clear
            </button>
          </div>
        </div>

        <!-- Comparison table -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden">
          <!-- Card headers -->
          <div class="border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30">
            <div id="compareHeaders" class="grid px-4 sm:px-5 py-5 gap-4"></div>
          </div>
          <!-- Data rows -->
          <div id="compareRows"></div>
        </div>
      </div>

    </div>
  </div>

  <!-- ========== STICKY BOTTOM BAR ========== -->
  <div id="bottomBar" class="hidden sticky bottom-0 z-40 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 shadow-[0_-4px_20px_rgba(0,0,0,0.08)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <span class="text-xs font-semibold text-gray-400 shrink-0"><span id="countLabel">0</span>/3 selected</span>
        <div id="bottomThumbs" class="flex items-center gap-2"></div>
      </div>
      <button onclick="scrollToCompare()" class="px-5 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold rounded-xl transition shrink-0 flex items-center gap-2">
        Compare
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
      </button>
    </div>
  </div>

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

  <script>
  const sel = new Map();
  const MAX = 3;
  let activeBank = 'all';

  function filterBank(slug) {
    activeBank = slug;
    document.querySelectorAll('.bank-tab').forEach(t => {
      const on = t.dataset.bank === slug;
      t.className = `bank-tab shrink-0 px-3 py-2 text-xs font-${on?'semibold':'medium'} rounded-lg transition ${on ? 'bg-brand-500 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'}`;
    });
    applyFilters();
  }

  function filterCards() {
    applyFilters();
  }

  function applyFilters() {
    const q = (document.getElementById('cardSearch').value || '').toLowerCase();
    document.querySelectorAll('.card-row').forEach(r => {
      const matchBank = activeBank === 'all' || r.dataset.bank === activeBank;
      const matchSearch = !q || r.dataset.cardName.toLowerCase().includes(q) || r.dataset.bankName.toLowerCase().includes(q);
      r.classList.toggle('hidden', !(matchBank && matchSearch));
    });
  }

  function toggleCard(row) {
    const id = row.dataset.cardId;
    if (sel.has(id)) {
      sel.delete(id);
      setRowState(row, false);
    } else {
      if (sel.size >= MAX) {
        row.style.transform = 'translateX(4px)';
        setTimeout(() => row.style.transform = 'translateX(-4px)', 80);
        setTimeout(() => row.style.transform = '', 160);
        return;
      }
      sel.set(id, {
        id, name: row.dataset.cardName, bankName: row.dataset.bankName,
        tier: row.dataset.tier, cardType: row.dataset.cardType,
        annualFee: row.dataset.annualFee, joiningFee: row.dataset.joiningFee,
        interestRate: row.dataset.interestRate,
        features: JSON.parse(row.dataset.features || '[]'),
        offerCount: row.dataset.offerCount,
        colorFrom: row.dataset.colorFrom, colorTo: row.dataset.colorTo,
      });
      setRowState(row, true);
    }
    render();
  }

  function setRowState(row, on) {
    const icon = row.querySelector('.card-add-icon');
    const plus = row.querySelector('.plus-icon');
    const check = row.querySelector('.check-icon');
    if (on) {
      icon.classList.add('bg-brand-500', 'border-brand-500', '!text-white');
      icon.classList.remove('border-gray-200', 'dark:border-gray-700', 'text-gray-400');
      plus.classList.add('hidden'); check.classList.remove('hidden');
      row.classList.add('bg-brand-50/40', 'dark:bg-brand-500/5');
    } else {
      icon.classList.remove('bg-brand-500', 'border-brand-500', '!text-white');
      icon.classList.add('border-gray-200', 'dark:border-gray-700', 'text-gray-400');
      plus.classList.remove('hidden'); check.classList.add('hidden');
      row.classList.remove('bg-brand-50/40', 'dark:bg-brand-500/5');
    }
  }

  function clearAll() {
    sel.clear();
    document.querySelectorAll('.card-row').forEach(r => setRowState(r, false));
    render();
  }

  function render() {
    const bar = document.getElementById('bottomBar');
    const section = document.getElementById('compareSection');
    const headers = document.getElementById('compareHeaders');
    const rows = document.getElementById('compareRows');
    const thumbs = document.getElementById('bottomThumbs');
    document.getElementById('countLabel').textContent = sel.size;

    if (sel.size === 0) {
      bar.classList.add('hidden');
      section.classList.add('hidden');
      return;
    }

    bar.classList.remove('hidden');
    const cards = Array.from(sel.values());

    // Bottom bar thumbnails
    thumbs.innerHTML = cards.map(c =>
      `<div class="w-10 h-[26px] rounded-md shrink-0 shadow-sm" style="background:linear-gradient(135deg,${c.colorFrom},${c.colorTo})"></div>`
    ).join('');

    // Show comparison
    section.classList.remove('hidden');
    const colTpl = '140px ' + cards.map(() => '1fr').join(' ');

    // Headers
    headers.style.gridTemplateColumns = colTpl;
    headers.innerHTML = '<div></div>' + cards.map(c => `
      <div class="text-center">
        <div class="w-full max-w-[140px] mx-auto aspect-[1.6/1] rounded-xl p-2.5 flex flex-col justify-between relative overflow-hidden shadow-sm mb-2" style="background:linear-gradient(135deg,${c.colorFrom},${c.colorTo})">
          <div class="absolute -bottom-4 -right-4 w-14 h-14 rounded-full" style="background:rgba(255,255,255,0.07)"></div>
          <div class="text-[7px] font-bold uppercase tracking-widest text-white/70 text-left">${esc(c.bankName)}</div>
          <div class="flex items-end justify-between">
            <div class="flex gap-[2px]">${'<span class="w-[3px] h-[3px] bg-white/30 rounded-full"></span>'.repeat(4)}</div>
            <div class="w-4 h-3 bg-gradient-to-br from-yellow-200/60 to-yellow-500/40 rounded-[2px]"></div>
          </div>
        </div>
        <h4 class="text-[11px] sm:text-xs font-bold leading-tight line-clamp-2 text-gray-900 dark:text-gray-100">${esc(c.name)}</h4>
        <p class="text-[9px] text-gray-400 mt-0.5 capitalize">${esc(c.tier||'Standard')}</p>
        <button onclick="event.stopPropagation(); removeCard('${c.id}')" class="mt-1.5 text-[10px] text-red-400 hover:text-red-500 font-medium transition">Remove</button>
      </div>
    `).join('');

    // Rows
    const fields = [
      {label:'Annual Fee', key:'annualFee', icon:'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'},
      {label:'Joining Fee', key:'joiningFee', icon:'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z'},
      {label:'Interest Rate', key:'interestRate', icon:'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941'},
      {label:'Network', key:'cardType', fmt: v => v ? v.charAt(0).toUpperCase()+v.slice(1) : null, icon:'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3'},
      {label:'Tier', key:'tier', fmt: v => v ? v.charAt(0).toUpperCase()+v.slice(1) : 'Standard', icon:'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z'},
      {label:'Offers', key:'offerCount', highlight:true, icon:'M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21'},
    ];

    let html = '';
    fields.forEach((f,i) => {
      const vals = cards.map(c => {
        let v = c[f.key];
        if (f.fmt) v = f.fmt(v);
        if (!v || v === 'None' || v === 'null') v = null;
        if (f.highlight && v && parseInt(v) > 0)
          return `<span class="inline-flex px-2 py-0.5 bg-brand-50 dark:bg-brand-500/10 text-brand-600 text-xs font-bold rounded-full">${esc(v)}</span>`;
        return v ? `<span class="text-sm font-medium text-gray-800 dark:text-gray-200">${esc(v)}</span>` : '<span class="text-gray-300 dark:text-gray-600">&mdash;</span>';
      });
      html += `<div class="grid items-center gap-3 px-4 sm:px-5 py-3 ${i>0?'border-t border-gray-50 dark:border-gray-800':''} hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition-colors" style="grid-template-columns:${colTpl}">
        <div class="flex items-center gap-2 text-gray-400"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="${f.icon}"/></svg><span class="text-xs font-medium text-gray-500 dark:text-gray-400 hidden sm:inline">${f.label}</span><span class="text-[10px] font-medium text-gray-500 sm:hidden">${f.label}</span></div>
        ${vals.map(v=>`<div class="text-center">${v}</div>`).join('')}
      </div>`;
    });

    // Features
    const allF = new Set();
    cards.forEach(c => { if(Array.isArray(c.features)) c.features.forEach(f => allF.add(f)) });
    if (allF.size > 0) {
      html += `<div class="grid items-center gap-3 px-4 sm:px-5 py-2.5 bg-gray-50 dark:bg-gray-800/30 border-t border-gray-100 dark:border-gray-800" style="grid-template-columns:${colTpl}">
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Features</div>
        ${cards.map(()=>'<div></div>').join('')}
      </div>`;
      allF.forEach(feat => {
        const vals = cards.map(c => {
          const has = Array.isArray(c.features) && c.features.includes(feat);
          return has
            ? '<svg class="w-4 h-4 text-brand-500 mx-auto" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>'
            : '<svg class="w-4 h-4 text-gray-300 dark:text-gray-600 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';
        });
        html += `<div class="grid items-center gap-3 px-4 sm:px-5 py-2" style="grid-template-columns:${colTpl}">
          <div class="text-[11px] text-gray-500 dark:text-gray-400 leading-tight">${esc(feat)}</div>
          ${vals.map(v=>`<div class="text-center">${v}</div>`).join('')}
        </div>`;
      });
    }

    rows.innerHTML = html;
  }

  function removeCard(id) {
    sel.delete(id);
    const row = document.querySelector(`.card-row[data-card-id="${id}"]`);
    if (row) setRowState(row, false);
    render();
  }

  function scrollToCompare() {
    document.getElementById('compareSection').scrollIntoView({behavior:'smooth',block:'start'});
  }

  function shareComparison() {
    const ids = Array.from(sel.keys()).join(',');
    const url = location.origin+'/compare?cards='+ids;
    navigator.clipboard.writeText(url).then(()=>{
      const btn = event.target.closest('button');
      const o = btn.innerHTML;
      btn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> Copied!';
      setTimeout(()=>btn.innerHTML=o,1500);
    });
  }

  function esc(s){return s?String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'):''}

  // Pre-select from URL
  (function(){
    const pre = @json($selectedIds);
    if(pre.length>0) pre.forEach(id=>{
      const r=document.querySelector(`.card-row[data-card-id="${id}"]`);
      if(r) toggleCard(r);
    });
  })();
  </script>
</body>
</html>
