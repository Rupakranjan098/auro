@extends('layouts.app')

@section('title', 'Share Your Experience | AURA Restaurant')

@section('content')
<div class="py-10 bg-emerald-950/80 border-b border-gold-500/20 text-center">
    <div class="max-w-2xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-1">Guest Voice & Appreciation</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white">How Was Your Dining Experience?</h1>
        <p class="text-xs text-gray-300 mt-1">
            @if(isset($table) && $table)
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-900/80 border border-gold-500/50 text-gold-300 text-xs font-bold mb-2 shadow">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                Dining at <strong>Table {{ $table->table_number }}</strong> ({{ $table->name ?? $table->seating_area }})
            </span>
            <div class="mt-1">
                <a href="{{ $table->qr_url }}" class="inline-flex items-center gap-1.5 text-xs text-gold-400 hover:text-gold-200 font-semibold underline transition">
                    <i class="fa-solid fa-utensils"></i> Switch to Digital Menu &amp; Place Table Order
                </a>
            </div>
            @elseif($qrCode && $qrCode->table_number)
            Dining at <strong>{{ $qrCode->title }}</strong> • AURA Restaurant
            @else
            Your genuine feedback guides our culinary masters.
            @endif
        </p>
    </div>
</div>

<div class="py-12 bg-[#041411]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <div class="glass-card rounded-3xl p-6 sm:p-10 border-2 border-gold-500/40 shadow-2xl space-y-8">
            
            <!-- Step 1: Star Rating -->
            <div class="text-center space-y-3">
                <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-bold block">1. Rate Your Experience</span>
                <div class="flex items-center justify-center gap-3 text-3xl sm:text-4xl" id="star-container">
                    <button type="button" onclick="setRating(1)" class="star-btn text-gold-400 transition transform hover:scale-125" data-val="1"><i class="fa-solid fa-star"></i></button>
                    <button type="button" onclick="setRating(2)" class="star-btn text-gold-400 transition transform hover:scale-125" data-val="2"><i class="fa-solid fa-star"></i></button>
                    <button type="button" onclick="setRating(3)" class="star-btn text-gold-400 transition transform hover:scale-125" data-val="3"><i class="fa-solid fa-star"></i></button>
                    <button type="button" onclick="setRating(4)" class="star-btn text-gold-400 transition transform hover:scale-125" data-val="4"><i class="fa-solid fa-star"></i></button>
                    <button type="button" onclick="setRating(5)" class="star-btn text-gold-400 transition transform hover:scale-125" data-val="5"><i class="fa-solid fa-star"></i></button>
                </div>
                <span id="rating-label" class="text-xs font-serif font-bold text-gold-300 block">5 Stars – Extraordinary Experience</span>
            </div>

            <!-- Step 2: Selectable Review Topics -->
            <div class="space-y-3 pt-4 border-t border-emerald-900/80">
                <div class="flex items-center justify-between">
                    <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-bold block">2. What Stood Out Most?</span>
                    <span class="text-[10px] text-gray-400">Select all that apply</span>
                </div>

                <div class="flex flex-wrap gap-2" id="topic-chips">
                    @php
                        $topics = [
                            'Food Quality',
                            'Taste & Flavour',
                            'Service Quality',
                            'Staff Behaviour',
                            'Restaurant Ambience',
                            'Cleanliness',
                            'Overall Experience'
                        ];
                    @endphp

                    @foreach($topics as $index => $t)
                    <button type="button" onclick="toggleTopic(this, '{{ $t }}')" class="topic-chip px-3.5 py-1.5 rounded-full text-xs font-medium border border-gold-500/30 transition {{ $index < 3 ? 'bg-gold-500/20 text-gold-200 border-gold-400 font-semibold' : 'bg-emerald-950/80 text-gray-300 hover:text-white' }}">
                        <i class="fa-solid fa-check text-[10px] mr-1.5 {{ $index < 3 ? 'inline' : 'hidden' }}"></i>{{ $t }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Step 3: Preferred Language & AI Generation Trigger -->
            <div class="space-y-3 pt-4 border-t border-emerald-900/80">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs uppercase tracking-[0.2em] text-gold-300 font-bold block">3. AI Review Assistant</span>
                        <span class="text-[11px] text-gray-400">Generates natural, genuine feedback drafts</span>
                    </div>

                    <!-- Language Switcher -->
                    <div class="flex items-center bg-emerald-950 rounded-xl p-1 border border-gold-500/30">
                        <button type="button" onclick="setLanguage('en')" id="lang-en" class="px-3 py-1 rounded-lg text-xs font-bold transition bg-gold-500 text-emerald-950">English</button>
                        <button type="button" onclick="setLanguage('hi')" id="lang-hi" class="px-3 py-1 rounded-lg text-xs font-bold transition text-gray-300 hover:text-white">हिन्दी</button>
                        <button type="button" onclick="setLanguage('hinglish')" id="lang-hinglish" class="px-3 py-1 rounded-lg text-xs font-bold transition text-gray-300 hover:text-white">Hinglish</button>
                    </div>
                </div>

                <button type="button" onclick="generateAiReview()" id="btn-generate-ai" class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-800 to-emerald-700 hover:from-emerald-700 hover:to-emerald-600 border border-gold-500/40 text-gold-200 text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition">
                    <i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i> Generate AI Review Suggestions
                </button>
            </div>

            <!-- AI Suggestions Picker -->
            <div id="ai-suggestions-box" class="space-y-2 hidden">
                <span class="text-[11px] uppercase tracking-wider text-gold-400 font-semibold block">Click any suggested draft to edit:</span>
                <div id="suggestions-list" class="space-y-2"></div>
            </div>

            <!-- Step 4: Editable Final Review Textarea -->
            <div class="space-y-2 pt-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs uppercase tracking-[0.2em] text-gold-300 font-bold block">4. Your Review (Feel free to personalize)</label>
                    <button type="button" onclick="copyReviewText()" class="text-xs text-gold-400 hover:text-gold-300 font-semibold flex items-center gap-1.5 transition">
                        <i class="fa-regular fa-copy"></i> <span id="copy-text">Copy Review</span>
                    </button>
                </div>
                <textarea id="final-review-input" rows="4" class="w-full bg-emerald-950/90 border border-gold-500/40 rounded-xl p-4 text-xs sm:text-sm text-white leading-relaxed focus:outline-none focus:border-gold-400 transition" placeholder="Write or select an AI-suggested review draft..."></textarea>
            </div>

            <!-- Customer Optional Identification -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div>
                    <label class="block text-[11px] uppercase text-gray-400 mb-1">Your Name (Optional)</label>
                    <input type="text" id="cust-name" placeholder="Guest Diner" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label class="block text-[11px] uppercase text-gray-400 mb-1">Phone (For VIP invites)</label>
                    <input type="tel" id="cust-phone" placeholder="+91..." class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-400">
                </div>
            </div>

            <!-- Action Buttons: Copy & Continue to Google Reviews -->
            <div class="space-y-3 pt-4 border-t border-emerald-900/80">
                
                <!-- Google Reviews Direct Button (Mandatory per Section 4) -->
                <button type="button" onclick="proceedToGoogleReview()" class="w-full py-4 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-2xl">
                    <i class="fa-brands fa-google text-lg"></i> Copy & Post to Google Reviews
                </button>

                <!-- Internal Save Button -->
                <button type="button" onclick="submitInternalReviewOnly()" class="w-full py-3 rounded-xl btn-outline-gold text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Submit Private Restaurant Feedback
                </button>
            </div>

            <div id="review-status-alert" class="hidden text-xs text-center p-3 rounded-xl"></div>

        </div>

    </div>
</div>

<script>
let currentRating = 5;
let currentLanguage = 'en';
let selectedTopics = ['Food Quality', 'Taste & Flavour', 'Service Quality'];
let qrCodeId = {{ $qrCode?->id ?? 'null' }};
const googleReviewUrl = "{{ $googleReviewUrl }}";

const ratingLabels = {
    5: "5 Stars – Extraordinary Experience",
    4: "4 Stars – Very Good Dining",
    3: "3 Stars – Average Experience",
    2: "2 Stars – Needs Improvement",
    1: "1 Star – Dissatisfied"
};

function setRating(val) {
    currentRating = val;
    document.getElementById('rating-label').textContent = ratingLabels[val] || val + " Stars";
    
    const stars = document.querySelectorAll('.star-btn');
    stars.forEach((btn, index) => {
        if (index < val) {
            btn.className = "star-btn text-gold-400 transition transform hover:scale-125";
            btn.innerHTML = '<i class="fa-solid fa-star"></i>';
        } else {
            btn.className = "star-btn text-gray-600 transition transform hover:scale-125";
            btn.innerHTML = '<i class="fa-regular fa-star"></i>';
        }
    });

    // Automatically trigger suggestion refresh
    generateAiReview();
}

function toggleTopic(btn, topic) {
    const icon = btn.querySelector('i');
    if (selectedTopics.includes(topic)) {
        selectedTopics = selectedTopics.filter(t => t !== topic);
        btn.className = "topic-chip px-3.5 py-1.5 rounded-full text-xs font-medium border border-gold-500/30 bg-emerald-950/80 text-gray-300 hover:text-white transition";
        icon.className = "fa-solid fa-check text-[10px] mr-1.5 hidden";
    } else {
        selectedTopics.push(topic);
        btn.className = "topic-chip px-3.5 py-1.5 rounded-full text-xs font-medium border border-gold-400 bg-gold-500/20 text-gold-200 font-semibold transition";
        icon.className = "fa-solid fa-check text-[10px] mr-1.5 inline";
    }
}

function setLanguage(lang) {
    currentLanguage = lang;
    ['en', 'hi', 'hinglish'].forEach(l => {
        const b = document.getElementById('lang-' + l);
        if (l === lang) {
            b.className = "px-3 py-1 rounded-lg text-xs font-bold transition bg-gold-500 text-emerald-950";
        } else {
            b.className = "px-3 py-1 rounded-lg text-xs font-bold transition text-gray-300 hover:text-white";
        }
    });
    generateAiReview();
}

async function generateAiReview() {
    const btn = document.getElementById('btn-generate-ai');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Formulating Suggestions...';

    try {
        const response = await fetch("{{ route('api.review.suggest') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                rating: currentRating,
                topics: selectedTopics,
                language: currentLanguage
            })
        });

        const data = await response.json();
        if (data.success && data.suggestions && data.suggestions.length > 0) {
            const container = document.getElementById('suggestions-list');
            container.innerHTML = '';
            
            data.suggestions.forEach((text, i) => {
                const card = document.createElement('div');
                card.className = "p-3 rounded-xl bg-emerald-950/90 border border-gold-500/30 text-xs text-gray-300 hover:border-gold-400 hover:bg-emerald-900/60 cursor-pointer transition";
                card.innerHTML = `<strong>Option ${i+1}:</strong> ${text}`;
                card.onclick = () => {
                    document.getElementById('final-review-input').value = text;
                };
                container.appendChild(card);
            });

            document.getElementById('ai-suggestions-box').classList.remove('hidden');
            // Auto fill the first suggestion into textarea
            document.getElementById('final-review-input').value = data.suggestions[0];
        }
    } catch (e) {
        console.error(e);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i> Generate AI Review Suggestions';
    }
}

function copyReviewText() {
    const text = document.getElementById('final-review-input').value;
    if (!text) return;
    navigator.clipboard.writeText(text);
    const copyLabel = document.getElementById('copy-text');
    copyLabel.textContent = "Copied to Clipboard!";
    setTimeout(() => copyLabel.textContent = "Copy Review", 2500);
}

async function proceedToGoogleReview() {
    const reviewText = document.getElementById('final-review-input').value;
    if (!reviewText) {
        alert('Please select or write a review before continuing.');
        return;
    }

    // 1. Copy to clipboard automatically for customer
    navigator.clipboard.writeText(reviewText);

    // 2. Submit review internally in background & log Google click
    await submitReviewToDatabase(true);

    // 3. Track Google click
    fetch("{{ route('api.review.track-google') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ qr_code_id: qrCodeId })
    });

    // 4. Open Google review link in new tab
    window.open(googleReviewUrl, '_blank');
}

async function submitInternalReviewOnly() {
    await submitReviewToDatabase(false);
}

async function submitReviewToDatabase(clickedGoogle) {
    const reviewText = document.getElementById('final-review-input').value;
    const alertBox = document.getElementById('review-status-alert');

    if (!reviewText) {
        alert('Please formulate or write a review first.');
        return;
    }

    try {
        const response = await fetch("{{ route('api.review.submit') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                qr_code_id: qrCodeId,
                customer_name: document.getElementById('cust-name').value || 'Guest Diner',
                customer_phone: document.getElementById('cust-phone').value || null,
                rating: currentRating,
                topics: selectedTopics,
                final_review: reviewText,
                language: currentLanguage,
            })
        });

        const data = await response.json();
        if (data.success) {
            alertBox.className = 'text-center text-xs p-3 rounded-xl bg-emerald-800 text-emerald-100 border border-emerald-400 block';
            alertBox.innerHTML = '<i class="fa-solid fa-circle-check mr-1.5"></i> Thank you! Your review has been saved successfully.';
        }
    } catch (e) {
        console.error(e);
    }
}

// Initial suggestion formulation on load
document.addEventListener('DOMContentLoaded', () => {
    generateAiReview();
});
</script>
@endsection

