<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Print Table QR Cards (All Tables) | AURA Restaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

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
            color: #e5edea;
            margin: 0;
            padding: 24px;
        }

        .qr-sheet-card {
            background-color: #041411 !important;
            background: #041411 !important;
            color: #e5edea !important;
            border-radius: 24px !important;
            padding: 24px !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6) !important;
            border: 3px solid #d4af37 !important;
            text-align: center !important;
            position: relative !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
            user-select: none !important;
        }

        .qr-sheet-card * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        .qr-box-white {
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #d4af37 !important;
            border-radius: 16px !important;
            padding: 12px !important;
            display: inline-block !important;
            margin: 0 auto !important;
        }

        .qr-svg-holder {
            width: 160px !important;
            height: 160px !important;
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
                size: A4 portrait;
                margin: 8mm;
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

            .qr-sheet-grid {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 16px !important;
            }

            .qr-sheet-card {
                background-color: #041411 !important;
                background: #041411 !important;
                border: 2px solid #d4af37 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/aura/logo.png');
        $logoSrc = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : asset('images/aura/logo.png');
    @endphp

    <!-- Top Action Bar -->
    <div class="no-print max-w-6xl mx-auto mb-8 flex flex-wrap items-center justify-between bg-[#041411]/90 backdrop-blur-md p-5 rounded-3xl shadow-xl border border-[#d4af37]/40 gap-4">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></span>
            <div>
                <h1 class="font-serif text-lg font-bold text-white">Printable Table QR Cards ({{ $tables->count() }} Tables)</h1>
                <span class="text-xs text-gold-300">Unified QR Codes for Digital Menu Ordering &amp; AI Reviews</span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-amber-600 to-yellow-600 hover:from-amber-500 hover:to-yellow-500 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-lg flex items-center gap-2 transition">
                <i class="fa-solid fa-print"></i> Print All / Save as PDF
            </button>
            <a href="{{ route('admin.tables.index') }}" class="px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-gray-300 font-bold text-xs uppercase tracking-wider transition">
                Back
            </a>
        </div>
    </div>

    <!-- Cards Grid (2 per row for high quality standee cutting) -->
    <div id="print-sheet-wrapper" class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 qr-sheet-grid">
        @foreach($tables as $table)
        <div class="qr-sheet-card flex flex-col justify-between space-y-4">
            
            <div class="flex items-center justify-between border-b border-[#d4af37]/40 pb-3">
                <img src="{{ $logoSrc }}" alt="AURA" class="h-9 w-auto object-contain filter drop-shadow">
                <div class="text-right">
                    <span class="text-[9px] tracking-widest uppercase text-[#d4af37] font-bold block">TABLE</span>
                    <span class="font-serif text-2xl font-black text-white leading-none">{{ $table->table_number }}</span>
                </div>
            </div>

            <!-- White QR Code Container with Gold Border -->
            <div class="qr-box-white">
                <div class="qr-svg-holder">
                    {!! $tableQrs[$table->id] ?? '' !!}
                </div>
                <span class="text-[8px] font-mono text-gray-700 font-bold block mt-1 uppercase tracking-wider">
                    SCAN TO ORDER
                </span>
            </div>

            <!-- Text & Area -->
            <div>
                <h3 class="font-serif text-sm font-bold text-[#d4af37]">{{ $table->name ?? "Table {$table->table_number}" }}</h3>
                <span class="text-[10px] text-gray-300 block">{{ $table->seating_area }} • {{ $table->capacity }} Seats</span>
                <p class="text-[10px] text-gray-300 mt-1 font-medium">Point phone camera to browse digital menu and order dishes directly to your table.</p>
            </div>

            <div class="pt-2 border-t border-[#d4af37]/30 flex items-center justify-between text-[9px] text-gray-400 font-mono">
                <span class="text-gold-400 font-bold">✨ Contactless Ordering &bull; 🍽️ Fast Kitchen Service</span>
                <span>aurarestaurant.com</span>
            </div>
        </div>
        @endforeach
    </div>

</body>
</html>
