@extends('layouts.nature')

@section('title', 'Verify Email — Bukit Embun')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12 bg-gradient-to-b from-emerald-950/5 to-stone-50">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-stone-200/80 p-8 text-center">
    <span class="inline-flex w-12 h-12 rounded-2xl bg-forest-900 text-amber-200 items-center justify-center font-serif font-bold text-xl shadow">BE</span>
    <h1 class="font-serif text-2xl font-bold text-forest-900 mt-4">Verify Your Email</h1>
    <p class="text-xs text-stone-500 mt-2 leading-relaxed">
      Thanks for joining Bukit Embun! We've sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
      Please click it before completing a reservation.
    </p>

    @if (session('status') == 'verification-link-sent')
    <div class="mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 font-medium">
      A new verification link has been sent to your email address.
    </div>
    @endif

    <div class="mt-6 flex flex-col gap-3">
      <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="w-full py-3 rounded-xl bg-terracotta-600 hover:bg-terracotta-700 text-white font-bold text-sm shadow transition cursor-pointer">
          Resend Verification Email
        </button>
      </form>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="text-xs font-semibold text-stone-500 hover:text-stone-800 hover:underline cursor-pointer">
          Log Out
        </button>
      </form>
    </div>
  </div>
</div>
@endsection