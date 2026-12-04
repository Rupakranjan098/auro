@extends('layouts.app')

@section('title', '500 - Server Exception | AURA Restaurant')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4 bg-[#041411]">
    <div class="max-w-md w-full text-center space-y-6 p-8 rounded-3xl bg-[#031511]/90 border-2 border-gold-500/40 shadow-2xl">
        <div class="w-20 h-20 mx-auto rounded-full bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 text-3xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <span class="text-xs uppercase tracking-[0.3em] text-gold-500 font-bold block">Temporary Service Interruption</span>
        <h1 class="font-serif text-3xl font-bold text-white">500 – Culinary Masters At Work</h1>
        <p class="text-xs text-gray-300 leading-relaxed">
            Our systems encountered a momentary glitch. The issue has been securely logged for administrative review.
        </p>
        <div class="pt-4 flex items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="px-6 py-2.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                Return to Home
            </a>
        </div>
    </div>
</div>
@endsection

