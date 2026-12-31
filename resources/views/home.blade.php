@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
    <section class="grid items-center gap-10 overflow-hidden rounded-2xl bg-white shadow-lg md:grid-cols-2">
        <div class="px-6 py-10 sm:px-10 lg:px-12">
            <p class="mb-3 font-semibold uppercase tracking-widest text-teal">Selamat datang di Lunarium</p>
            <h1 class="text-4xl font-bold leading-tight text-blue sm:text-5xl">
                Temukan semua kebutuhan petualanganmu di Teyvat.
            </h1>
            <p class="mt-5 text-lg leading-relaxed text-gray-600">
                Jelajahi karakter, senjata, dan artefak dengan mudah.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('characters.index') }}" class="rounded-lg bg-teal px-5 py-3 font-semibold text-white transition hover:bg-blue">
                    Jelajahi Karakter
                </a>

            </div>
        </div>

        <div class="h-64 bg-gradient-to-br from-teal to-blue sm:h-80 md:h-full md:min-h-[26rem]">
            <img
                src="{{ asset('img/Genshin-Impact-Snezhnaya.jpg') }}"
                alt="Pemandangan dunia Genshin Impact"
                onerror="this.style.display='none'"
                class="h-full w-full object-cover"
            >
        </div>
    </section>

    <section class="py-12 sm:py-16" aria-labelledby="catalog-heading">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-semibold uppercase tracking-widest text-teal">Jelajahi Teyvat</p>
                <h2 id="catalog-heading" class="mt-1 text-3xl font-bold text-gray-900">Lihat katalog</h2>
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            <a href="{{ route('characters.index') }}" class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h3 class="text-xl font-bold text-gray-900 group-hover:text-teal">Karakter</h3>
                <p class="mt-2 text-gray-600">Temukan karakter berdasarkan elemen dan region.</p>
                <span class="mt-5 inline-block font-semibold text-teal">Lihat karakter &rarr;</span>
            </a>

            <a href="{{ route('weapons.index') }}" class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h3 class="text-xl font-bold text-gray-900 group-hover:text-teal">Senjata</h3>
                <p class="mt-2 text-gray-600">Jelajahi jenis senjata, rarity, dan statistiknya.</p>
                <span class="mt-5 inline-block font-semibold text-teal">Lihat senjata &rarr;</span>
            </a>

            <a href="{{ route('artefacts.index') }}" class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h3 class="text-xl font-bold text-gray-900 group-hover:text-teal">Artefak</h3>
                <p class="mt-2 text-gray-600">Cari set artefak dan bonus yang sesuai.</p>
                <span class="mt-5 inline-block font-semibold text-teal">Lihat artefak &rarr;</span>
            </a>
        </div>
    </section>

    <!-- <section class="mb-12 rounded-2xl bg-blue px-6 py-8 text-white shadow-lg sm:px-10 sm:py-10">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div>
                <p class="font-semibold uppercase tracking-widest text-teal">Siap melanjutkan petualangan?</p>
                <h2 class="mt-2 text-3xl font-bold">Pilih layanan yang kamu butuhkan</h2>
                <p class="mt-2 max-w-2xl text-white/80">Buat request tanpa perlu masuk ke akun.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('topups.create') }}" class="rounded-lg bg-white px-5 py-3 font-semibold text-blue transition hover:bg-gray-100">
                    Request Top Up
                </a>
                <a href="{{ route('jokis.create') }}" class="rounded-lg border border-white px-5 py-3 font-semibold text-white transition hover:bg-white/10">
                    Request Joki
                </a>
            </div>
        </div>
    </section> -->

    @auth
        @role('admin')
            <section class="mb-12 rounded-xl border border-teal/20 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900">Administrasi</h2>
                <p class="mt-1 text-gray-600">Kelola pesanan dan verifikasi pembayaran.</p>
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="{{ route('topups.index') }}" class="rounded-lg bg-teal px-4 py-2 font-semibold text-white hover:bg-blue">Transaksi Top Up</a>
                    <a href="{{ route('jokis.index') }}" class="rounded-lg bg-teal px-4 py-2 font-semibold text-white hover:bg-blue">Transaksi Joki</a>
                </div>
            </section>
        @endrole
    @endauth
</div>
@endsection
