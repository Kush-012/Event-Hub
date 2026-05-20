@extends('layouts.app')
@section('title', 'Sign In')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[linear-gradient(135deg,rgba(134,216,212,0.36),rgba(252,244,223,0.94)_48%,rgba(254,229,155,0.46))] px-4 py-12">
    <div class="w-full max-w-md animate-fade-in">
        <div class="mb-8 text-center">
            <div class="relative mb-4 inline-flex h-16 w-16 items-center justify-center overflow-hidden rounded-3xl bg-violet-800 text-lg font-black text-white shadow-xl shadow-fuchsia-500/20 ring-1 ring-white">
                <span class="absolute -right-4 -top-4 h-10 w-10 rounded-full bg-fuchsia-400"></span>
                <span class="absolute -bottom-5 left-1 h-10 w-10 rounded-full bg-violet-500/80"></span>
                <span class="relative">EH</span>
            </div>
            <h1 class="text-3xl font-black tracking-tight text-zinc-950">Welcome back</h1>
            <p class="mt-2 text-zinc-500">Sign in to your EventHub workspace</p>
        </div>

        <div class="rounded-3xl border border-white/70 bg-white/85 p-8 shadow-xl shadow-fuchsia-900/10 backdrop-blur">
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4">
                    <div class="mb-1 flex items-center gap-2">
                        <svg class="h-4 w-4 text-rose-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.7 7.3a1 1 0 0 0-1.4 1.4L8.6 10l-1.3 1.3a1 1 0 1 0 1.4 1.4l1.3-1.3 1.3 1.3a1 1 0 0 0 1.4-1.4L11.4 10l1.3-1.3a1 1 0 0 0-1.4-1.4L10 8.6 8.7 7.3Z" clip-rule="evenodd" /></svg>
                        <span class="text-sm font-bold text-rose-700">Oops</span>
                    </div>
                    @foreach($errors->all() as $error)
                        <p class="text-sm text-rose-600">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-zinc-700">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input-field" placeholder="you@example.com" required autofocus>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-zinc-700">Password</label>
                    <div x-data="{ show: false }" class="relative">
                        <input :type="show ? 'text' : 'password'" id="password" name="password" class="input-field pr-12" placeholder="Enter your password" required>
                        <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-md p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500" aria-label="Toggle password visibility">
                            <svg x-show="!show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.46 12C3.73 7.94 7.52 5 12 5c4.48 0 8.27 2.94 9.54 7-1.27 4.06-5.06 7-9.54 7-4.48 0-8.27-2.94-9.54-7Z" /></svg>
                            <svg x-cloak x-show="show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.58 10.58A2 2 0 0 0 12 14a2 2 0 0 0 1.42-.58M9.88 5.14A10.4 10.4 0 0 1 12 5c4.48 0 8.27 2.94 9.54 7a9.98 9.98 0 0 1-2.07 3.36M6.1 6.1A10.1 10.1 0 0 0 2.46 12C3.73 16.06 7.52 19 12 19c1.11 0 2.17-.18 3.16-.52" /></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-fuchsia-500 px-5 py-3.5 text-base font-black text-zinc-950 shadow-lg shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2">
                    Sign In
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-zinc-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-bold text-fuchsia-700 hover:text-fuchsia-800">Create one free</a>
        </p>
    </div>
</div>
@endsection
