@extends('layouts.app')

@section('title', '404 - Table or Page Not Found | AURA Restaurant')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-16 px-4 bg-[#041411]">
    <div class="max-w-md w-full text-center space-y-6 p-8 rounded-3xl bg-[#031511]/90 border-2 border-gold-500/40 shadow-2xl">
        <div class="w-20 h-20 mx-auto rounded-full bg-gold-500/10 border border-gold-500/30 flex items-center justify-center text-gold-400 text-3xl">
            <i class="fa-solid fa-compass"></i>
        </div>
        <span class="text-xs uppercase tracking-[0.3em] text-gold-500 font-bold block">Page Not Located</span>
        <h1 class="font-serif text-3xl font-bold text-white">404 – Gastronomy Not Found</h1>
        <p class="text-xs text-gray-300 leading-relaxed">
            The page, table station, or dish you requested could not be found or has been moved to another section.
        </p>
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 py-2.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                Return Home
            </a>
            <a href="{{ route('menu') }}" class="w-full sm:w-auto px-6 py-2.5 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider">
                View Digital Menu
            </a>
        </div>
    </div>
</div>
@endsection

