@extends('layouts.blank')

@section('title', 'Vandaag')

@section('content')
  <!-- STATUS BAR SPACER (mobile feel) -->
  <div class="h-4"></div>

  <!-- HEADER -->
  <header class="px-5">
    <div class="flex items-center justify-between">
      <h1 class="text-3xl font-bold">Vandaag</h1>
      <div class="flex items-center gap-3 text-white/80">
        <!-- Kalender -->
        <button class="p-2 rounded-xl bg-white/5 hover:bg-white/10" aria-label="Kalender">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M8 2v4M16 2v4M3 10h18M4 6h16a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1z" />
          </svg>
        </button>
        <!-- Scan -->
        <button class="p-2 rounded-xl bg-white/5 hover:bg-white/10" aria-label="Scan">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M4 7V5a1 1 0 0 1 1-1h2M13 4h2a1 1 0 0 1 1 1v2M20 13v2a1 1 0 0 1-1 1h-2M7 20H5a1 1 0 0 1-1-1v-2" />
          </svg>
        </button>
        <!-- Snel toevoegen -->
        <button class="p-2 rounded-xl bg-white/5 hover:bg-white/10" aria-label="Snel toevoegen">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2">
            <path d="M12 5v14M5 12h14" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Remaining calories banner -->
    <p class="mt-2 text-sm">
      <span class="text-white/80">Je kunt nog</span>
      <span class="font-semibold">743</span>
      <span class="text-white/80">calorieën eten</span>
    </p>

    <!-- Progress bar -->
    <div class="mt-3">
      <div class="flex justify-between text-xs text-white/70">
        <span>1.134 calorieën gegeten</span>
        <span>Doel: 1.877</span>
      </div>
      <div class="mt-2 h-2 rounded-full bg-white/10 overflow-hidden">
        <div class="h-full bg-[color:var(--accent)]" style="width:60%"></div>
      </div>
      <div class="mt-2 text-xs text-white/70">0 kcal</div>
    </div>
  </header>

  <!-- MACROS RINGS -->
  <section class="px-5 mt-5">
    <div class="grid grid-cols-3 gap-4">
      <!-- Carbs -->
      <div class="flex flex-col items-center">
        <div class="ring-chart relative">
          <svg width="96" height="96" viewBox="0 0 36 36" class="block">
            <circle class="bg" cx="18" cy="18" r="15.5" fill="none" stroke-width="3.5" />
            <circle cx="18" cy="18" r="15.5" fill="none" stroke="var(--ring-carb)" stroke-width="3.5"
              stroke-linecap="round" stroke-dasharray="44,100" transform="rotate(-90 18 18)" />
            <text x="18" y="18" dy="4" text-anchor="middle" font-size="9">44%</text>
          </svg>
        </div>
        <div class="mt-2 text-center">
          <div class="text-sm">Koolhydraten</div>
          <div class="text-[11px] text-white/70">1,31g over</div>
        </div>
      </div>

      <!-- Protein -->
      <div class="flex flex-col items-center">
        <div class="ring-chart relative">
          <svg width="96" height="96" viewBox="0 0 36 36" class="block">
            <circle class="bg" cx="18" cy="18" r="15.5" fill="none" stroke-width="3.5" />
            <circle cx="18" cy="18" r="15.5" fill="none" stroke="var(--ring-prot)" stroke-width="3.5"
              stroke-linecap="round" stroke-dasharray="80,100" transform="rotate(-90 18 18)" />
            <text x="18" y="18" dy="4" text-anchor="middle" font-size="9">80%</text>
          </svg>
        </div>
        <div class="mt-2 text-center">
          <div class="text-sm">Eiwit</div>
          <div class="text-[11px] text-white/70">23g over</div>
        </div>
      </div>

      <!-- Fat -->
      <div class="flex flex-col items-center">
        <div class="ring-chart relative">
          <svg width="96" height="96" viewBox="0 0 36 36" class="block">
            <circle class="bg" cx="18" cy="18" r="15.5" fill="none" stroke-width="3.5" />
            <circle cx="18" cy="18" r="15.5" fill="none" stroke="var(--ring-fat)" stroke-width="3.5"
              stroke-linecap="round" stroke-dasharray="66,100" transform="rotate(-90 18 18)" />
            <text x="18" y="18" dy="4" text-anchor="middle" font-size="9">66%</text>
          </svg>
        </div>
        <div class="mt-2 text-center">
          <div class="text-sm">Vet</div>
          <div class="text-[11px] text-white/70">18g over</div>
        </div>
      </div>
    </div>
  </section>

  <!-- MEAL SECTIONS -->
  <main class="px-5 mt-4 space-y-6 pb-28">
    <!-- Lunch Group -->
    <section>
      <div class="flex items-center justify-between">
        <h2 class="text-white/90 text-sm uppercase tracking-wide">Lunch</h2>
        <div class="text-xs text-[color:var(--accent)]">750 calorieën (40%)</div>
      </div>

      <div class="mt-3 space-y-3">
        <!-- Card item 1 -->
        <article class="bg-[color:var(--card)] rounded-2xl p-3 flex gap-3 items-center shadow">
          <img src="https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=200&q=80" alt="impact diet whey"
            class="w-12 h-12 rounded-lg object-cover" />
          <div class="flex-1 min-w-0">
            <h3 class="font-medium truncate">impact diet whey strawberry shortcake</h3>
            <p class="text-xs text-white/60">207 kcal • 56,5 gram / ml</p>
          </div>
          <button class="shrink-0 p-2 rounded-full bg-white/5 hover:bg-white/10" aria-label="Meer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white/70">
              <path
                d="M12 6.75a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM12 13.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM12 20.25a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z" />
            </svg>
          </button>
        </article>

        <!-- Card item 2 -->
        <article class="bg-[color:var(--card)] rounded-2xl p-3 flex gap-3 items-center shadow">
          <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=200&q=80" alt="panini kip kaas"
            class="w-12 h-12 rounded-lg object-cover" />
          <div class="flex-1 min-w-0">
            <h3 class="font-medium truncate">panini kip kaas <span class="text-white/50">panos</span></h3>
            <p class="text-xs text-white/60">543 kcal • hele panini (235 gram)</p>
          </div>
          <button class="shrink-0 p-2 rounded-full bg-white/5 hover:bg-white/10" aria-label="Meer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white/70">
              <path
                d="M12 6.75a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM12 13.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM12 20.25a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z" />
            </svg>
          </button>
        </article>
      </div>
    </section>

    <!-- Snacks Group -->
    <section>
      <div class="flex items-center justify-between">
        <h2 class="text-white/90 text-sm uppercase tracking-wide">Snacks na lunch</h2>
        <div class="text-xs text-[color:var(--accent)]">384 calorieën (20%)</div>
      </div>

      <div class="mt-3 space-y-3">
        <!-- Card item 1 -->
        <article class="bg-[color:var(--card)] rounded-2xl p-3 flex gap-3 items-center shadow">
          <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=200&q=80" alt="Halfvolle melk"
            class="w-12 h-12 rounded-lg object-cover" />
          <div class="flex-1 min-w-0">
            <h3 class="font-medium truncate">Halfvolle Melk <span class="text-white/50">De Zaanse Hoeve</span></h3>
            <p class="text-xs text-white/60">384 kcal • 800 gram / ml</p>
          </div>
          <button class="shrink-0 p-2 rounded-full bg-white/5 hover:bg-white/10" aria-label="Meer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white/70">
              <path
                d="M12 6.75a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM12 13.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM12 20.25a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z" />
            </svg>
          </button>
        </article>
      </div>
    </section>
  </main>

  <!-- FLOATING ACTION BUTTON -->
  <button
    class="fixed right-5 bottom-24 w-14 h-14 rounded-full bg-[color:var(--accent)] text-black font-bold shadow-lg grid place-items-center"
    aria-label="Voeg toe">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7">
      <path d="M12 5v14M5 12h14" />
    </svg>
  </button>

  <!-- TAB BAR -->
  <nav class="fixed bottom-0 inset-x-0 bg-[color:var(--card)]/95 backdrop-blur border-t border-white/5">
    <div class="flex items-center justify-around h-16">
      <button class="flex flex-col items-center gap-1 text-[color:var(--accent)]">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
          <path d="M3 4h18M3 12h18M3 20h18" />
        </svg>
        <span class="text-xs">Dagboek</span>
      </button>
      <button class="flex flex-col items-center gap-1 text-white/70">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
          <path d="M3 6h18v12H3zM7 10h4v4H7z" />
        </svg>
        <span class="text-xs">Boodschappen</span>
      </button>
      <button class="flex flex-col items-center gap-1 text-white/70">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
          <path d="M12 12a5 5 0 1 0-10 0 8 8 0 1 0 16 0H4z" />
        </svg>
        <span class="text-xs">Ik</span>
      </button>
    </div>
  </nav>
@endsection