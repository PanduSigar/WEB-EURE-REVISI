@extends('layouts.customer')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid gap-8 rounded-3xl border border-gray-200 bg-gray-50 p-6 md:grid-cols-2 md:p-10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.3rem] text-gray-500">Selamat datang</p>
            <h1 class="mt-4 text-4xl font-bold tracking-tight">Masuk ke EURE</h1>
            <p class="mt-4 text-gray-600">Nikmati pengalaman belanja dengan pilihan hijab premium dan layanan pelanggan yang cepat.</p>
        </div>

        <div class="space-y-6">
            <form action="/masuk" method="POST" class="space-y-4 rounded-2xl bg-white p-5 shadow-sm">
                @csrf
                <h2 class="text-xl font-semibold">Masuk</h2>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" class="input-field" required>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Password</label>
                    <input type="password" name="password" class="input-field" required>
                </div>
                <button type="submit" class="btn-primary w-full">Masuk</button>
            </form>

            <form action="/daftar" method="POST" class="space-y-4 rounded-2xl bg-white p-5 shadow-sm">
                @csrf
                <h2 class="text-xl font-semibold">Daftar</h2>
                <div>
                    <label class="mb-1 block text-sm font-medium">Nama</label>
                    <input type="text" name="nama" class="input-field" required>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" class="input-field" required>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Password</label>
                    <input type="password" name="password" class="input-field" required>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="input-field" required>
                </div>
                <button type="submit" class="btn-primary w-full">Daftar</button>
            </form>
        </div>
    </div>
</div>
@endsection
