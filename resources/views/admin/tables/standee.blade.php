<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table {{ $table->table_number }} Standee Tent Card | AURA Restaurant</title>
    <!-- Tailwind CSS for screen utilities -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- html2pdf.js for 1-click high-resolution PDF download -->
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
            margin: 0;
            padding: 0;
            color: #e5edea;
        }

        /* Screen standee wrapper */
        .standee-screen-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 16px;
        }

        /* Standee Card Core (Identical styling for both screen & print) */
        .standee-card {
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
            overflow: hidden !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8) !important;
            margin: 0 auto !important;
            user-select: none !important;
            -webkit-user-select: none !important;
        }

        /* Corner Gold Stars */
        .corner-star {
            position: absolute !important;
            color: #d4af37 !important;
            opacity: 0.65 !important;
            font-size: 13px !important;
            line-height: 1 !important;
        }
        .star-tl { top: 10px !important; left: 12px !important; }
        .star-tr { top: 10px !important; right: 12px !important; }
        .star-bl { bottom: 10px !important; left: 12px !important; }
        .star-br { bottom: 10px !important; right: 12px !important; }

        /* Brand Header */
        .brand-header {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            margin-bottom: 16px !important;
        }
        .brand-logo-img {
            height: 54px !important;
            width: auto !important;
            object-fit: contain !important;
            margin-bottom: 6px !important;
            display: block !important;
        }
        .brand-sub {
            font-size: 9.5px !important;
            letter-spacing: 0.35em !important;
            text-transform: uppercase !important;
            color: #d1d5db !important;
            font-weight: 600 !important;
            display: block !important;
        }

        /* Dine-In Station Pill */
        .table-banner-pill {
            display: inline-block !important;
            background-color: #072e25 !important;
            background: #072e25 !important;
            border: 1px solid rgba(212, 175, 55, 0.65) !important;
            border-radius: 18px !important;
            padding: 10px 24px !important;
            margin-bottom: 16px !important;
        }
        .pill-sub {
            font-size: 10.5px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.25em !important;
            color: #d4af37 !important;
            font-weight: 700 !important;
            display: block !important;
        }
        .pill-title {
            font-family: 'Playfair Display', serif !important;
            font-size: 29px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            letter-spacing: 0.05em !important;
            display: block !important;
            line-height: 1.15 !important;
            margin-top: 2px !important;
        }
        .pill-area {
            font-size: 11px !important;
            color: #d1d5db !important;
            display: block !important;
            margin-top: 2px !important;
        }

        /* Pure White QR Frame with Gold Border */
        .qr-white-frame {
            display: inline-block !important;
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #d4af37 !important;
            border-radius: 18px !important;
            padding: 16px !important;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4) !important;
            margin-bottom: 16px !important;
        }
        .qr-svg-wrapper {
            width: 200px !important;
            height: 200px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 auto !important;
            background-color: #ffffff !important;
        }
        .qr-svg-wrapper svg {
            width: 100% !important;
            height: 100% !important;
            display: block !important;
        }
        .qr-caption-text {
            display: block !important;
            margin-top: 8px !important;
            font-family: monospace !important;
            font-size: 8.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.12em !important;
            text-transform: uppercase !important;
            color: #4b5563 !important;
        }

        /* Instruction Area */
        .instruction-area {
            margin-bottom: 16px !important;
        }
        .instruction-heading {
            font-family: 'Playfair Display', serif !important;
            font-size: 17.5px !important;
            font-weight: 700 !important;
            color: #d4af37 !important;
            margin: 0 0 5px 0 !important;
            line-height: 1.25 !important;
        }
        .instruction-text {
            font-size: 11.5px !important;
            color: #d1d5db !important;
            line-height: 1.45 !important;
            margin: 0 !important;
            padding: 0 8px !important;
            font-weight: 500 !important;
        }

        /* Bottom Divider & Footer */
        .standee-divider {
            border: none !important;
            border-top: 1px solid rgba(212, 175, 55, 0.4) !important;
            margin: 12px 0 !important;
        }
        .standee-footer-row {
            display: flex !important;
            align-items: center !important;
            justify-content: space-around !important;
            font-size: 10px !important;
            color: #d1d5db !important;
            font-weight: 600 !important;
            letter-spacing: 0.05em !important;
        }
        .footer-bullet {
            color: #d4af37 !important;
            font-size: 8px !important;
        }

        /* ========================================================
           BULLETPROOF PRINT CSS: FORCES ALL COLORS & DARK GREEN BG
           ======================================================== */
        @media print {
            @page {
                size: auto;
                margin: 0mm;
            }

            *, *::before, *::after {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            ::selection {
                background: transparent !important;
            }

            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background-color: transparent !important;
                background: transparent !important;
                width: 100% !important;
                height: 100% !important;
            }

            .no-print {
                display: none !important;
            }

            .standee-screen-wrapper {
                padding: 0 !important;
                margin: 0 !important;
                min-height: 100vh !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                background: transparent !important;
            }

            .standee-card {
                background-color: #041411 !important;
                background: #041411 !important;
                color: #e5edea !important;
                border: 4px solid #d4af37 !important;
                border-radius: 28px !important;
                width: 380px !important;
                max-width: 380px !important;
                margin: auto !important;
                padding: 32px 24px !important;
                box-shadow: none !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .standee-card * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .corner-star {
                color: #d4af37 !important;
            }

            .brand-sub {
                color: #d1d5db !important;
            }

            .table-banner-pill {
                background-color: #072e25 !important;
                background: #072e25 !important;
                border: 1px solid rgba(212, 175, 55, 0.7) !important;
            }

            .pill-sub {
                color: #d4af37 !important;
            }

            .pill-title {
                color: #ffffff !important;
            }

            .pill-area {
                color: #d1d5db !important;
            }

            .qr-white-frame {
                background-color: #ffffff !important;
                background: #ffffff !important;
                border: 2px solid #d4af37 !important;
            }

            .qr-caption-text {
                color: #4b5563 !important;
            }

            .instruction-heading {
                color: #d4af37 !important;
            }

            .instruction-text {
                color: #d1d5db !important;
            }

            .standee-divider {
                border-top: 1px solid rgba(212, 175, 55, 0.4) !important;
            }

            .standee-footer-row {
                color: #d1d5db !important;
            }

            .footer-bullet {
                color: #d4af37 !important;
            }
        }
    </style>
</head>
<body>

    @php
        // Inline base64 logo so printing & html2pdf never suffer from external image load delays
        $logoPath = public_path('images/aura/logo.png');
        $logoSrc = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : asset('images/aura/logo.png');
    @endphp

    <div class="standee-screen-wrapper">

        <!-- Top Action & Instruction Bar (Hidden during printing) -->
        <div class="no-print max-w-xl w-full mb-8 bg-[#041411]/90 backdrop-blur-md p-5 rounded-3xl shadow-2xl border border-[#d4af37]/40 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></span>
                    <h2 class="font-serif text-base font-bold text-white">Table {{ $table->table_number }} Unified Standee</h2>
                </div>
                <div class="flex items-center gap-2">
                    <!-- Browser Print / Save as PDF Button -->
                    <button onclick="triggerPrint()" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-600 to-yellow-600 hover:from-amber-500 hover:to-yellow-500 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-lg flex items-center gap-2 transition transform hover:scale-105">
                        <i class="fa-solid fa-print"></i> Print / Save as PDF
                    </button>
                    <!-- 1-Click High-Res PDF Download -->
                    <button onclick="downloadPdfDirectly()" id="btn-pdf-download" class="px-4 py-2.5 rounded-full bg-[#072e25] hover:bg-[#0a4235] text-gold-300 border border-[#d4af37]/60 font-bold text-xs uppercase tracking-wider shadow flex items-center gap-2 transition">
                        <i class="fa-solid fa-file-pdf"></i> <span id="pdf-btn-label">Download PDF</span>
                    </button>
                    <a href="{{ route('admin.tables.index') }}" class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-gray-300 font-bold text-xs uppercase tracking-wider transition">
                        Back
                    </a>
                </div>
            </div>

            <!-- Print Guarantee Notice -->
            <div class="text-[11px] text-gray-300 bg-black/40 p-2.5 rounded-xl border border-gold-500/20 flex items-start gap-2">
                <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5"></i>
                <div>
                    <span class="font-bold text-gold-300">Color-Preservation Enabled:</span>
                    Strict print-color-adjust rules enforce the luxury emerald green background, golden borders, and table badges so they will <strong class="text-white">not</strong> turn white when printing or saving as PDF.
                </div>
            </div>
        </div>

        <!-- ========================================================
             STAND-ALONE UNIFIED STANDEE CARD (PRINT & SCREEN ELEMENT)
             Contains ONE single QR Code for Digital Menu & AI Reviews
             ======================================================== -->
        <div id="standee-print-card" class="standee-card">
            
            <!-- 4 Corner Gold Stars -->
            <div class="corner-star star-tl">✦</div>
            <div class="corner-star star-tr">✦</div>
            <div class="corner-star star-bl">✦</div>
            <div class="corner-star star-br">✦</div>

            <!-- Brand Crest & Header -->
            <div class="brand-header">
                <img src="{{ $logoSrc }}" alt="AURA Restaurant" class="brand-logo-img">
                <span class="brand-sub">Fine Dining &amp; Royal Lounge</span>
            </div>

            <!-- Table Number Banner Pill -->
            <div class="table-banner-pill">
                <span class="pill-sub">Dine-In Station</span>
                <span class="pill-title">
                    TABLE {{ $table->table_number }}
                </span>
                <span class="pill-area">{{ $table->name ?? $table->seating_area }}</span>
            </div>

            <!-- High-Res QR Code Frame with White Backdrop & Gold Border -->
            <div class="qr-white-frame">
                <div class="qr-svg-wrapper">
                    {!! $svgQr !!}
                </div>
                <span class="qr-caption-text">
                    SCAN TO ORDER
                </span>
            </div>

            <!-- Customer Instructions (Communicates Direct Menu Ordering) -->
            <div class="instruction-area">
                <h3 class="instruction-heading">Scan With Your Phone Camera</h3>
                <p class="instruction-text">
                    Browse our complete live menu, customize your order, and send requests directly to our culinary chefs.
                </p>
            </div>

            <!-- Horizontal Divider Line -->
            <hr class="standee-divider">

            <!-- Bottom Feature Bullets -->
            <div class="standee-footer-row">
                <span>✨ Contactless Ordering</span>
                <span class="footer-bullet">•</span>
                <span>🍽️ Fast Kitchen Service</span>
            </div>
        </div>

    </div>

    <script>
        function triggerPrint() {
            window.print();
        }

        // Direct 1-Click High-Res PDF Generator via html2pdf
        function downloadPdfDirectly() {
            const btn = document.getElementById('btn-pdf-download');
            const label = document.getElementById('pdf-btn-label');
            const element = document.getElementById('standee-print-card');

            if (!element) return;

            btn.disabled = true;
            label.textContent = 'Generating PDF...';

            const opt = {
                margin:       [10, 10, 10, 10],
                filename:     'AURA_Table_{{ $table->table_number }}_Standee.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { 
                    scale: 3, 
                    useCORS: true,
                    backgroundColor: null,
                    letterRendering: true
                },
                jsPDF:        { unit: 'mm', format: 'a5', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.disabled = false;
                label.textContent = 'Download PDF';
            }).catch(err => {
                console.error('PDF generation error:', err);
                btn.disabled = false;
                label.textContent = 'Download PDF';
                window.print();
            });
        }
    </script>
</body>
</html>
