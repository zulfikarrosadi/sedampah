@extends('layouts.nature')

@section('title', 'Reset Password — Bukit Embun')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12 bg-gradient-to-b from-emerald-950/5 to-stone-50">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-stone-200/80 p-8">
    <div class="text-center mb-6">
      <span class="inline-flex w-12 h-12 rounded-2xl bg-forest-900 text-amber-200 items-center justify-center font-serif font-bold text-xl shadow">BE</span>
      <h1 class="font-serif text-2xl font-bold text-forest-900 mt-3">Set New Password</h1>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
      @csrf
      <input type="hidden" name="token" value="{{ $request->route('token') }}">

      <div>
        <label for="email" class="block text-xs font-bold uppercase text-stone-600 mb-1">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
          class="w-full rounded-xl border-stone-300 text-sm focus:ring-forest-800 focus:border-forest-800">
        @error('email')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password" class="block text-xs font-bold uppercase text-stone-600 mb-1">New Password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
          class="w-full rounded-xl border-stone-300 text-sm focus:ring-forest-800 focus:border-forest-800">
        @error('password')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password_confirmation" class="block text-xs font-bold uppercase text-stone-600 mb-1">Confirm New Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
          class="w-full rounded-xl border-stone-300 text-sm focus:ring-forest-800 focus:border-forest-800">
      </div>

      <button type="submit" class="w-full py-3 rounded-xl bg-terracotta-600 hover:bg-terracotta-700 text-white font-bold text-sm shadow transition cursor-pointer">
        Reset Password
      </button>
    </form>
  </div>
</div>
@endsection