<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin — {{ setting('site_name', 'PKBM MESRA') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-primary">
    <div aria-hidden="true" class="absolute -bottom-[260px] -right-[200px] h-[620px] w-[620px] rounded-full bg-accent"></div>
    <div aria-hidden="true" class="absolute -left-[60px] top-[80px] h-[160px] w-[160px] rounded-full border border-white/40"></div>
    <main class="relative flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-[420px] rounded-[28px] bg-white p-7 shadow-2xl md:p-9">
            <div class="flex items-center gap-3">
                <img src="{{ logo_url() }}" alt="Logo PKBM MESRA" class="h-12 w-12 object-contain">
                <div><p class="text-lg font-bold text-navy">{{ setting('site_name', 'PKBM MESRA') }}</p><p class="text-xs font-semibold text-primary">Panel Admin SPMB</p></div>
            </div>
            <h1 class="mt-7 text-2xl font-bold text-navy">Masuk</h1>
            <p class="mt-1 text-sm text-ink-soft">Gunakan email dan kata sandi akun admin.</p>
            @if (session('status'))<x-site.alert type="success" class="mt-5">{{ session('status') }}</x-site.alert>@endif
            <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" @class(['input h-12', 'input-error' => $errors->has('email')])>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div x-data="{ show: false }">
                    <label for="password" class="label">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="input h-12 pr-12">
                        <button type="button" @click="show = !show" class="absolute right-1 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center text-ink-soft" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"><x-icon name="eye" class="h-4 w-4" /></button>
                    </div>
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <label class="flex min-h-[44px] items-center gap-2.5 text-sm text-navy"><input type="checkbox" name="remember" value="1" class="h-5 w-5 rounded border-[#9AA3B5] text-primary focus:ring-primary"> Ingat saya</label>
                <button type="submit" class="btn-primary h-12 w-full">Masuk</button>
            </form>
            <a href="{{ route('public.beranda') }}" class="mt-5 inline-flex min-h-[40px] items-center text-sm font-semibold text-ink-soft hover:text-primary">← Kembali ke situs</a>
        </div>
    </main>
</body>
</html>
