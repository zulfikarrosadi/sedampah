@extends('layouts.nature')

@section('title', 'Forgot Password — Bukit Embun')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12 bg-gradient-to-b from-emerald-950/5 to-stone-50">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-stone-200/80 p-8">
    <div class="text-center mb-6">
      <span class="inline-flex w-12 h-12 rounded-2xl bg-forest-900 text-amber-200 items-center justify-center font-serif font-bold text-xl shadow">BE</span>
      <h1 class="font-serif text-2xl font-bold text-forest-900 mt-3">Forgot Password?</h1>
      <p class="text-xs text-stone-500 mt-1">Enter your email address and we'll send you a reset link.</p>
    </div>

    @if (session('status'))
    <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 font-medium">
      {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-xs font-bold uppercase text-stone-600 mb-1">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
          class="w-full rounded-xl border-stone-300 text-sm focus:ring-forest-800 focus:border-forest-800">
        @error('email')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="w-full py-3 rounded-xl bg-terracotta-600 hover:bg-terracotta-700 text-white font-bold text-sm shadow transition cursor-pointer">
        Email Password Reset Link
      </button>
    </form>

    <p class="text-center text-xs text-stone-500 mt-6 pt-4 border-t border-stone-100">
      <a href="{{ route('login') }}" class="font-bold text-forest-900 hover:underline">&larr; Back to Sign In</a>
    </p>
  </div>
</div>
@endsection