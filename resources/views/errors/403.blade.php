@extends('layouts.app')

@section('title', '403 - Restricted Access | AURA Restaurant')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4 bg-[#041411]">
    <div class="max-w-md w-full text-center space-y-6 p-8 rounded-3xl bg-[#031511]/90 border-2 border-gold-500/40 shadow-2xl">
        <div class="w-20 h-20 mx-auto rounded-full bg-rose-500/10 border border-rose-500/30 flex items-center justify-center text-rose-400 text-3xl">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <span class="text-xs uppercase tracking-[0.3em] text-rose-400 font-bold block">Access Restricted</span>
        <h1 class="font-serif text-3xl font-bold text-white">403 – Forbidden Request</h1>
        <p class="text-xs text-gray-300 leading-relaxed">
            You do not possess the required administrator privileges or session credentials to access this protected area.
        </p>
        <div class="pt-4 flex items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="px-6 py-2.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                Return to Safety
            </a>
            <a href="{{ route('admin.login') }}" class="px-6 py-2.5 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider">
                Staff Sign-In
            </a>
        </div>
    </div>
</div>
@endsection

