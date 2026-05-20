@extends('layouts.app')
@section('title', 'Create Account')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[linear-gradient(135deg,rgba(134,216,212,0.36),rgba(252,244,223,0.94)_48%,rgba(254,229,155,0.46))] px-4 py-12">
    <div class="w-full max-w-md animate-fade-in">
        <div class="mb-8 text-center">
            <div class="relative mb-4 inline-flex h-16 w-16 items-center justify-center overflow-hidden rounded-3xl bg-violet-800 text-lg font-black text-white shadow-xl shadow-fuchsia-500/20 ring-1 ring-white">
                <span class="absolute -right-4 -top-4 h-10 w-10 rounded-full bg-fuchsia-400"></span>
                <span class="absolute -bottom-5 left-1 h-10 w-10 rounded-full bg-violet-500/80"></span>
                <span class="relative">EH</span>
            </div>
            <h1 class="text-3xl font-black tracking-tight text-zinc-950">Join EventHub</h1>
            <p class="mt-2 text-zinc-500">Create your account and start exploring</p>
        </div>

        <div class="rounded-3xl border border-white/70 bg-white/85 p-8 shadow-xl shadow-fuchsia-900/10 backdrop-blur">
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4">
                    <div class="mb-1 flex items-center gap-2">
                        <svg class="h-4 w-4 text-rose-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.7 7.3a1 1 0 0 0-1.4 1.4L8.6 10l-1.3 1.3a1 1 0 1 0 1.4 1.4l1.3-1.3 1.3 1.3a1 1 0 0 0 1.4-1.4L11.4 10l1.3-1.3a1 1 0 0 0-1.4-1.4L10 8.6 8.7 7.3Z" clip-rule="evenodd" /></svg>
                        <span class="text-sm font-bold text-rose-700">Please fix the following</span>
                    </div>
                    @foreach($errors->all() as $error)
                        <p class="text-sm text-rose-600">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-zinc-700">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="input-field" placeholder="John Doe" required autofocus>
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-zinc-700">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input-field" placeholder="you@example.com" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-zinc-700">I want to...</label>
                    <div x-data="{ role: '{{ old('role', 'attendee') }}' }" class="grid grid-cols-2 gap-3">
                        <label @click="role = 'attendee'" :class="role === 'attendee' ? 'border-fuchsia-500 bg-fuchsia-50 ring-2 ring-fuchsia-500/20' : 'border-zinc-200 hover:border-zinc-300'" class="relative flex cursor-pointer flex-col items-center rounded-2xl border-2 p-4 transition">
                            <input type="radio" name="role" value="attendee" x-model="role" class="sr-only">
                            <span class="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-fuchsia-100 text-sm font-black text-fuchsia-700">A</span>
                            <span class="text-sm font-bold text-zinc-800">Attend Events</span>
                            <span class="mt-0.5 text-xs text-zinc-500">Browse & book</span>
                        </label>
                        <label @click="role = 'organiser'" :class="role === 'organiser' ? 'border-violet-500 bg-violet-50 ring-2 ring-violet-500/20' : 'border-zinc-200 hover:border-zinc-300'" class="relative flex cursor-pointer flex-col items-center rounded-2xl border-2 p-4 transition">
                            <input type="radio" name="role" value="organiser" x-model="role" class="sr-only">
                            <span class="mb-2 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-violet-100 text-sm font-black text-violet-700">O</span>
                            <span class="text-sm font-bold text-zinc-800">Organise Events</span>
                            <span class="mt-0.5 text-xs text-zinc-500">Create & manage</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-zinc-700">Password</label>
                    <input type="password" id="password" name="password" class="input-field" placeholder="Min. 8 characters" required>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-zinc-700">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input-field" placeholder="Repeat your password" required>
                </div>

                <button type="submit" class="w-full rounded-xl bg-fuchsia-500 px-5 py-3.5 text-base font-black text-zinc-950 shadow-lg shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2">
                    Create Account
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-zinc-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-bold text-fuchsia-700 hover:text-fuchsia-800">Sign in</a>
        </p>
    </div>
</div>
@endsection
