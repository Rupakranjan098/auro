<?php

namespace App\Services;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class QrReviewService
{
    /**
     * Generate SVG QR code markup
     */
    public function generateSvg(string $url, int $size = 250): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        return $writer->writeString($url);
    }

    /**
     * Generate Data URI for SVG QR Code
     */
    public function generateDataUri(string $url, int $size = 250): string
    {
        $svg = $this->generateSvg($url, $size);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * AI Review Suggestion Engine
     * Supports: English, Hindi, Hinglish
     * Adapts accurately based on rating and selected topics
     */
    public function generateReviewSuggestions(int $rating, array $topics, string $language = 'en', ?string $customerNote = null): array
    {
        $geminiKey = Setting::get('gemini_api_key');

        if (!empty($geminiKey) && strlen($geminiKey) > 10) {
            try {
                $aiSuggestions = $this->queryGeminiApi($geminiKey, $rating, $topics, $language, $customerNote);
                if (!empty($aiSuggestions)) {
                    return $aiSuggestions;
                }
            } catch (\Exception $e) {
                Log::warning('Gemini AI review generation fallback: ' . $e->getMessage());
            }
        }

        // High quality intelligent template matrix
        return $this->generateIntelligentSuggestions($rating, $topics, $language, $customerNote);
    }

    protected function generateIntelligentSuggestions(int $rating, array $topics, string $language, ?string $customerNote): array
    {
        $topicsList = !empty($topics) ? implode(', ', $topics) : 'Overall Experience';

        if ($rating >= 5) {
            if ($language === 'hi') {
                return [
                    "AURA Restaurant में खाना और अनुभव वाकई लाजवाब था! यहाँ का माहौल बहुत शांत और सुंदर है, और स्टाफ का व्यवहार भी बेहद विनम्र था। खासकर {$topicsList} ने हमारा दिल जीत लिया। जरूर दोबारा आएंगे!",
                    "5-स्टार अनुभव! AURA Restaurant का इंटीरियर बहुत ही खूबसूरत है। खाना बेहद स्वादिष्ट और फ्रेश था। फैमिली और फ्रेंड्स के साथ डिनर के लिए सबसे बेहतरीन जगह। Highly recommended!",
                    "बेहद शानदार डाइनिंग! हमने यहाँ बहुत अच्छा समय बिताया। सर्विस सुपरफास्ट थी और टेस्ट लाजवाब था। हर चीज़ में परफेक्शन दिखा!",
                ];
            } elseif ($language === 'hinglish') {
                return [
                    "AURA Restaurant ka experience ekdum next level tha! Interior aur ambience bohot aesthetic hai. Food quality aur taste 10/10 tha, especially {$topicsList}. Staff bhi bohot polite aur attentive tha. Must visit!",
                    "Superb dining experience at AURA Restaurant! Ambience bahut classy hai aur food fresh & delicious tha. Best spot in town for family and date nights. Highly recommended!",
                    "Kya kamaal ka restaurant hai! Food presentation se lekar taste sab kuch top notch tha. Definitely 5 stars for the service and peaceful aura!",
                ];
            } else {
                return [
                    "Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding {$topicsList} made our visit truly unforgettable. Everything was served fresh and flavorful. Highly recommended!",
                    "A true culinary gem! From the elegant interior decor to the delectable gourmet dishes, AURA Restaurant sets a whole new benchmark. The service was prompt, polite, and attentive throughout. Will definitely be returning!",
                    "Outstanding five-star hospitality! The atmosphere is wonderfully serene, the food is bursting with rich flavors, and the staff treats you like royalty. A must-visit dining destination!",
                ];
            }
        } elseif ($rating === 4) {
            if ($language === 'hi') {
                return [
                    "AURA Restaurant में हमारा अनुभव काफी अच्छा रहा। खाना स्वादिष्ट था और माहौल भी बहुत खूबसूरत था। थोड़ी देर के लिए वेटिंग थी, पर ओवरऑल सर्विस और खाना बहुत बढ़िया रहा।",
                    "बहुत अच्छा खाना और बेहतरीन माहौल! स्टाफ मददगार था और टेस्ट काफी पसंद आया। दोबारा जरूर आना चाहेंगे।",
                ];
            } elseif ($language === 'hinglish') {
                return [
                    "Overall bohot accha experience raha AURA Restaurant mein. Food quality was really good aur ambience bhi kaafi soothing hai. Great place to chill and enjoy good food!",
                    "Good food and lovely atmosphere at AURA. Service was courteous and the dishes tasted authentic. Looking forward to visiting again!",
                ];
            } else {
                return [
                    "Really enjoyed our visit to AURA Restaurant! The food was delicious, beautifully presented, and the emerald green ambience added a wonderful charm to our evening. Courteous staff and great flavors.",
                    "A very pleasant dining experience at AURA Restaurant. Highlights were definitely the flavors and the inviting atmosphere. Keep up the good work!",
                ];
            }
        } elseif ($rating === 3) {
            if ($language === 'hi') {
                return [
                    "खाना और माहौल ठीक-ठाक था। टेस्ट अच्छा था लेकिन सर्विस थोड़ी और तेज हो सकती थी। कुल मिलाकर एक सामान्य अनुभव रहा।",
                ];
            } elseif ($language === 'hinglish') {
                return [
                    "Decent experience at AURA Restaurant. Food was okay and the ambience is nice, though there is room for improvement in service speed. Hope to see better next time.",
                ];
            } else {
                return [
                    "An average dining experience at AURA Restaurant. The ambience is nice and food was decent, but there is scope for faster service and warmer hospitality. Hope to see improvements on my next visit.",
                ];
            }
        } else {
            // 1 or 2 stars - honest feedback
            if ($language === 'hi') {
                return [
                    "दुर्भाग्यवश हमारा अनुभव अच्छा नहीं रहा। सर्विस काफी धीमी थी और खाने में अपेक्षित स्वाद नहीं मिला। मैनेजमेंट से उम्मीद है कि वे सुधार करेंगे।",
                ];
            } elseif ($language === 'hinglish') {
                return [
                    "Experience hamare expectation ke mutabik nahi tha. Service slow thi aur food taste mein improvement ki zaroorat hai. Hope management addresses this.",
                ];
            } else {
                return [
                    "Our experience fell short of expectations. The service was delayed and the food flavors could be improved significantly. Sharing this honest feedback hoping the management addresses these areas.",
                ];
            }
        }
    }

    protected function queryGeminiApi(string $apiKey, int $rating, array $topics, string $language, ?string $customerNote): ?array
    {
        $topicsStr = implode(', ', $topics);
        $prompt = "You are a customer review assistant for 'AURA Restaurant' (a fine-dining restaurant with elegant emerald green and gold aesthetics).
A customer had a {$rating}-star experience.
Selected topics to highlight: {$topicsStr}.
Customer note: {$customerNote}.
Language requested: {$language} (en = English, hi = Hindi in Devanagari script, hinglish = conversational Hindi in Latin alphabet).

Generate 3 natural, authentic-sounding, and concise review options (between 25 and 55 words each) that genuinely reflect this customer's feedback. Do not exaggerate or create fake claims.
Return ONLY a valid JSON array of 3 strings, e.g. [\"Review 1\", \"Review 2\", \"Review 3\"]. No markdown code block fences.";

        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->timeout(6)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                ]
            ]);

        if ($response->successful()) {
            $text = $response->json('candidates.0.content.parts.0.text');
            if ($text) {
                // Strip code blocks if present
                $clean = preg_replace('/```json|```/', '', $text);
                $clean = trim($clean);
                $decoded = json_decode($clean, true);
                if (is_array($decoded) && count($decoded) > 0) {
                    return $decoded;
                }
            }
        }

        return null;
    }
}

