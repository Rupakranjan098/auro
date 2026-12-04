<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Standee Tent Card – {{ $qrCode->title }} | AURA Restaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b1a16;
            margin: 0;
            padding: 24px;
            color: #e5edea;
        }

        .standee-review-card {
            width: 380px !important;
            max-width: 100% !important;
            background-color: #041411 !important;
            background: #041411 !important;
            color: #e5edea !important;
            border-radius: 28px !important;
            padding: 32px 24px !important;
            border: 4px solid #d4af37 !important;
            text-align: center !important;
            position: relative !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8) !important;
            margin: 0 auto !important;
            user-select: none !important;
        }

        .standee-review-card * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        .qr-white-container {
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #d4af37 !important;
            border-radius: 18px !important;
            padding: 16px !important;
            display: inline-block !important;
            margin: 0 auto !important;
        }

        .qr-svg-holder {
            width: 190px !important;
            height: 190px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .qr-svg-holder svg {
            width: 100% !important;
            height: 100% !important;
            display: block !important;
        }

        @media print {
            @page {
                size: auto;
                margin: 0;
            }

            body {
                background: transparent !important;
                background-color: transparent !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .print-wrapper {
                min-height: 100vh !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            .standee-review-card {
                background-color: #041411 !important;
                background: #041411 !important;
                border: 4px solid #d4af37 !important;
                box-shadow: none !important;
                page-break-inside: avoid !important;
            }
        }
    </style>
</head>
<body class="p-8 flex flex-col items-center justify-center min-h-screen">

    @php
        $logoPath = public_path('images/aura/logo.png');
        $logoSrc = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : asset('images/aura/logo.png');
    @endphp

    <!-- Print Control Bar -->
    <div class="no-print mb-6 flex items-center gap-4 bg-[#041411]/90 p-4 rounded-2xl border border-gold-500/40">
        <button onclick="window.print()" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-amber-600 to-yellow-600 hover:from-amber-500 hover:to-yellow-500 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-lg flex items-center gap-2">
            🖨️ Print Standee / Save as PDF
        </button>
        <span class="text-xs text-gold-300">Exact color preservation enabled</span>
    </div>

    <div class="print-wrapper">
        <div class="standee-review-card space-y-5">
            
            <!-- Logo Header -->
            <div class="flex flex-col items-center">
                <img src="{{ $logoSrc }}" alt="AURA Crest" class="h-14 w-auto object-contain mb-2 filter drop-shadow">
                <span class="text-[9.5px] tracking-[0.35em] uppercase text-gray-300 font-semibold">Fine Dining &amp; Royal Lounge</span>
            </div>

            <div class="py-2 px-5 rounded-2xl bg-[#072e25] border border-[#d4af37]/60 inline-block">
                <span class="text-xs font-serif font-bold text-white tracking-wider uppercase">
                    {{ $qrCode->title }}
                </span>
            </div>

            <!-- High-Res QR Code Box -->
            <div class="qr-white-container">
                <div class="qr-svg-holder">
                    {!! $svgQr !!}
                </div>
                <span class="text-[8.5px] font-mono text-gray-700 font-bold block mt-2 uppercase tracking-wider">
                    SCAN FOR AI REVIEW
                </span>
            </div>

            <!-- Call to Action -->
            <div class="space-y-1">
                <h2 class="font-serif text-lg font-bold text-[#d4af37]">Scan To Share Your Dining Review</h2>
                <p class="text-xs text-gray-300 leading-relaxed px-2 font-medium">
                    Point your mobile camera to rate your experience and generate a personalized AI review in 1 click.
                </p>
            </div>

            <div class="pt-4 border-t border-[#d4af37]/30 flex items-center justify-around text-[10px] text-gray-300 font-semibold">
                <span>⭐ AI Review</span>
                <span>•</span>
                <span>🌟 Google Rating</span>
                <span>•</span>
                <span>💬 Verified Feedback</span>
            </div>

        </div>
    </div>

</body>
</html>
