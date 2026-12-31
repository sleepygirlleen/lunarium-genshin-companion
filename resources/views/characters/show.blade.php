@extends('layouts.app')

@section('title', "Character: $character->name")

@section('content')
    @php
        $primaryArtworkUrl = $character->splash_art_url ?: $character->avatar_url;
        $avatarFallbackUrl = $character->splash_art_url ? $character->avatar_url : null;
    @endphp

    <div class="mx-auto max-w-6xl px-4">
        <section class="relative overflow-hidden rounded-4xl border border-white/30 bg-midnight shadow-2xl">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-purple via-midnight to-teal opacity-80"></div>
            <div class="relative grid lg:grid-cols-5">
                <div class="relative flex min-h-[22rem] items-center justify-center overflow-hidden lg:col-span-3 lg:min-h-[36rem]">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-midnight/80 via-transparent to-midnight/20"></div>

                    @if ($primaryArtworkUrl)
                        <img
                            src="{{ $primaryArtworkUrl }}"
                            referrerpolicy="no-referrer"
                            data-avatar-fallback="{{ $avatarFallbackUrl }}"
                            onerror="if (this.dataset.avatarFallback && this.dataset.fallbackUsed !== 'true') { this.dataset.fallbackUsed = 'true'; this.src = this.dataset.avatarFallback; } else { this.hidden = true; document.getElementById('character-artwork-placeholder').classList.remove('hidden'); }"
                            alt="{{ $character->name }} character artwork"
                            class="relative z-10 max-h-[42rem] min-h-[22rem] w-full object-contain p-5 md:p-8"
                        >
                    @endif

                    <div
                        id="character-artwork-placeholder"
                        class="{{ $primaryArtworkUrl ? 'hidden' : '' }} absolute inset-0 flex flex-col items-center justify-center gap-4 text-silver"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25" d="M3 16.5l4.5-4.5a2.121 2.121 0 013 0l1.5 1.5m2-2l1.5-1.5a2.121 2.121 0 013 0L21 15m-2.25 5.25H5.25A2.25 2.25 0 013 18V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v12a2.25 2.25 0 01-2.25 2.25zM8.25 8.25h.008v.008H8.25V8.25z" />
                        </svg>
                        <p class="font-oswald text-lg tracking-widest">Artwork unavailable</p>
                    </div>

                    <span class="absolute bottom-4 left-5 z-20 text-xs uppercase tracking-[0.25em] text-silver/80">
                        Character archive
                    </span>
                </div>

                <div class="relative z-10 flex flex-col justify-center p-6 text-white md:p-10 lg:col-span-2">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-[0.3em] text-bermuda">
                        {{ $character->nation }} · {{ $character->element }}
                    </p>
                    <h1 class="font-oswald text-4xl font-bold leading-tight md:text-5xl">{{ $character->name }}</h1>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full border border-pink/50 bg-midnight/60 px-4 py-2 text-sm font-semibold text-pink">
                            {{ $character->rarity }} Star
                        </span>
                        <span class="rounded-full border border-bermuda/50 bg-midnight/60 px-4 py-2 text-sm font-semibold text-bermuda">
                            {{ $character->element }}
                        </span>
                        @if ($character->faction)
                            <span class="rounded-full border border-white/30 bg-midnight/60 px-4 py-2 text-sm text-silver">
                                {{ $character->faction }}
                            </span>
                        @endif
                    </div>
                    <p class="mt-8 max-w-md leading-relaxed text-silver">
                        Explore {{ $character->name }}'s profile, recommended weapons, and artefacts.
                    </p>
                </div>
            </div>
        </section>

        <section class="mt-8 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-white/60 bg-white/90 p-6 shadow-lg">
                <h2 class="mb-5 font-oswald text-2xl font-bold text-midnight">Character Profile</h2>
                <dl class="space-y-4">
                    <div class="flex justify-between gap-4 border-b border-purple/15 pb-3">
                        <dt class="font-semibold text-black/70">Name</dt>
                        <dd class="text-right font-medium text-black">{{ $character->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-purple/15 pb-3">
                        <dt class="font-semibold text-black/70">Rarity</dt>
                        <dd class="text-right font-medium text-black">{{ $character->rarity }} Star</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-purple/15 pb-3">
                        <dt class="font-semibold text-black/70">Nation</dt>
                        <dd class="text-right font-medium text-black">{{ $character->nation }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-purple/15 pb-3">
                        <dt class="font-semibold text-black/70">Element</dt>
                        <dd class="text-right font-medium text-black">{{ $character->element }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="font-semibold text-black/70">Faction</dt>
                        <dd class="text-right font-medium text-black">{{ $character->faction ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-white/60 bg-white/90 p-6 shadow-lg">
                    <h2 class="mb-4 font-oswald text-2xl font-bold text-midnight">Weapons</h2>
                    @if ($character->weapons->isNotEmpty())
                        <ul class="space-y-2 text-black">
                            @foreach ($character->weapons as $weapon)
                                <li class="rounded-lg bg-violet/60 px-4 py-3">{{ $weapon->name }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-black/70">No weapons assigned</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-white/60 bg-white/90 p-6 shadow-lg">
                    <h2 class="mb-4 font-oswald text-2xl font-bold text-midnight">Artefacts</h2>
                    @if ($character->artefacts->isNotEmpty())
                        <ul class="space-y-2 text-black">
                            @foreach ($character->artefacts as $artefact)
                                <li class="rounded-lg bg-violet/60 px-4 py-3">{{ $artefact->name }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-black/70">No artefacts assigned</p>
                    @endif
                </div>
            </div>
        </section>

        <div class="flex flex-wrap justify-center gap-4 py-10">
            @auth
                @role('admin')
                    <a href="{{ route('characters.edit', $character) }}"
                       class="rounded-lg bg-blue px-6 py-2 font-medium text-white transition hover:bg-teal">
                        Edit
                    </a>
                    <button type="button"
                            class="rounded-lg bg-blue px-6 py-2 font-medium text-white transition hover:bg-pink hover:text-midnight"
                            onclick="openModal('deleteModal')">
                        Delete
                    </button>

                    <div id="deleteModal" class="fixed inset-0 z-30 hidden items-center justify-center bg-black/60">
                        <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-xl">
                            <h3 class="mb-4 text-xl font-semibold text-midnight">Confirm Delete</h3>
                            <p class="mb-6 text-black/70">
                                Are you sure you want to delete this character? This action cannot be undone.
                            </p>
                            <div class="flex justify-end gap-4">
                                <button type="button"
                                        class="rounded-lg bg-teal px-4 py-2 font-medium text-white transition hover:bg-blue"
                                        onclick="closeModal('deleteModal')">
                                    Cancel
                                </button>
                                <form action="{{ route('characters.destroy', $character) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg bg-blue px-4 py-2 font-medium text-white transition hover:bg-pink hover:text-midnight">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endrole
            @endauth

            <a href="{{ route('characters.index') }}"
               class="rounded-lg bg-teal px-6 py-2 font-medium text-white transition hover:bg-blue">
                Back to Characters
            </a>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }
    </script>
@endsection
