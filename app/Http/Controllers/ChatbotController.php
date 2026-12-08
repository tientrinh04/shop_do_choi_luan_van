<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Http, Log};
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function handleChat(Request $request)
    {
        $request->validate(['message' => 'required|string|max:2000']);
        $message = trim($request->input('message'));
        $lowerMsg = mb_strtolower($message);
        $plainMsg = $this->removeAccents($lowerMsg);

        // 1. Tư vấn theo độ tuổi cụ thể & giai đoạn phát triển (CSDL)
        $ageInMonths = $this->extractMonths($plainMsg);
        $isAskingDevelopment = Str::contains($plainMsg, ['phat trien', 'tu van', 'giai doan', 'dac diem']);
        $stageMatch = $this->findMatchingStages($plainMsg);

        if ($ageInMonths !== null) {
            $giaiDoan = DB::table('GIAIDOANPHATTRIEN')
                ->where('GDPT_DT_MIN', '<=', $ageInMonths)
                ->where('GDPT_DT_MAX', '>=', $ageInMonths)
                ->first();

            if ($giaiDoan) {
                $productKeywords = ['do choi', 'san pham', 'sp', 'mon', 'goi y', 'tim', 'mua', 'cho xem', 'muon xem'];
                $isAskingProduct = Str::contains($plainMsg, $productKeywords);

                if (!$isAskingProduct) {
                    return response()->json([
                        'reply' => "Dạ, đối với bé ở giai đoạn <b>" . e($giaiDoan->GDPT_TEN)
                            . "</b>, đặc điểm phát triển: <i>" . e($giaiDoan->GDPT_MOTA)
                            . "</i>.<br><br>Nếu anh/chị cần gợi ý đồ chơi phù hợp, cứ nhắn em nhé! 😊"
                    ]);
                }

                $limit = preg_match('/(\d+)\s*(sp|san pham|mon|do choi)/ui', $plainMsg, $m)
                    ? min(20, max(1, (int) $m[1])) : 3;

                $products = DB::table('SANPHAM')->where('GDPT_MA', $giaiDoan->GDPT_MA)->limit($limit)->get();
                $count = $products->count();

                $reply = $count === 0
                    ? "Dạ, hiện shop chưa tìm thấy sản phẩm phù hợp với độ tuổi này ạ!❤️<br>"
                    : "Dạ, shop gửi anh/chị {$count} mẫu sản phẩm phù hợp ạ:<br>";

                return response()->json([
                    'reply' => $reply . $this->renderProductList($products) . "Anh/chị có thể xem thêm tại danh mục của shop nhé!"
                ]);
            }
        } elseif ($isAskingDevelopment && !$stageMatch['is_detailed']) {
            return response()->json([
                'reply' => "Dạ, để em tư vấn đặc điểm phát triển chính xác nhất, anh/chị cho em biết <b>độ tuổi</b> của bé (ví dụ: 6 tháng, 12 tháng, 2 tuổi rưỡi...) nhé! 😊"
            ]);
        }

        // 2. Phản hồi thông tin cửa hàng & chính sách từ CSDL
        if (Str::contains($plainMsg, ['khuyen mai', 'giam gia', 'uu dai'])) {
            return response()->json(['reply' => $this->getPromotionsReply()]);
        }
        if (Str::contains($plainMsg, ['dia chi', 'shop o dau', 'cua hang o dau', 'lien he', 'sdt', 'so dien thoai', 'gio mo cua', 'may gio'])) {
            return response()->json([
                'reply' => "Dạ, thông tin liên hệ của shop đây ạ:<br>"
                    . "📍 <b>Địa chỉ:</b> Đường 3/2, Ninh Kiều, Cần Thơ<br>"
                    . "📞 <b>Điện thoại:</b> 0123 456 789<br>"
                    . "✉️ <b>Email:</b> tienb2203478@student.ctu.edu.vn<br>"
                    . "⏰ <b>Giờ mở cửa:</b> T2 - CN (7:00 - 21:00)<br><br>Anh/chị cần hỗ trợ thêm gì không ạ? 😊"
            ]);
        }
        if (Str::contains($plainMsg, ['thuong hieu', 'nha san xuat', 'hang'])) {
            return response()->json(['reply' => $this->getBrandsReply()]);
        }
        if (Str::contains($plainMsg, ['van chuyen', 'giao hang', 'ship'])) {
            return response()->json(['reply' => $this->getShippingReply()]);
        }
        if (Str::contains($plainMsg, ['thanh toan', 'tra tien'])) {
            return response()->json(['reply' => $this->getPaymentReply()]);
        }

        // 3. Ưu tiên tìm kiếm sản phẩm trực tiếp theo TÊN, MÔ TẢ hoặc GIỚI TÍNH
        $hasProductIntent = Str::contains($plainMsg, [
            'do choi', 'san pham', 'sp', 'tim', 'mua', 'cho xem', 'muon xem',
            'xem mau', 'xem sp', 'xem san pham', 'gia', 'bao nhieu', 'goi y'
        ]);

        $cleanKeyword = $this->extractSearchKeyword($plainMsg);
        $genderFilter = $this->extractGender($plainMsg);

        if (!$isAskingDevelopment && ($cleanKeyword !== '' || $genderFilter !== null)) {
            $limit = preg_match('/(\d+)\s*(sp|san pham|mon|do choi)/ui', $plainMsg, $m)
                ? min(20, max(1, (int) $m[1])) : 5;

            $matchedIds = $this->searchProducts($cleanKeyword, $genderFilter, $limit);

            if (!empty($matchedIds)) {
                $orderList = implode(',', array_map(fn($id) => "'" . addslashes($id) . "'", $matchedIds));
                $products = DB::table('SANPHAM')
                    ->whereIn('SP_MA', $matchedIds)
                    ->orderByRaw("FIELD(SP_MA, {$orderList})")
                    ->get();

                return response()->json([
                    'reply' => "Dạ, shop tìm thấy các sản phẩm phù hợp đây ạ:<br>"
                        . $this->renderProductList($products)
                        . "Anh/chị bấm vào sản phẩm để xem chi tiết nhé!"
                ]);
            }
        }

        // 4. Khớp từ / cụm từ trong đặc điểm hoặc tên giai đoạn phát triển
        $matchedStages = $stageMatch['stages'];
        $matchedDetails = $stageMatch['details'];
        $isDetailed = $stageMatch['is_detailed'];

        if ($matchedStages->isNotEmpty()) {
            $stageCodes = $matchedStages->pluck('GDPT_MA')->toArray();

            $limit = preg_match('/(\d+)\s*(sp|san pham|mon|do choi)/ui', $plainMsg, $m)
                ? min(20, max(1, (int) $m[1])) : ($isDetailed ? 3 : 5);

            $stageInfoHtml = "";
            foreach ($matchedStages as $gd) {
                $stageInfoHtml .= "• <b>" . e($gd->GDPT_TEN) . "</b>: " . e($gd->GDPT_MOTA) . "<br>";
            }

            if ($isDetailed && !empty($matchedDetails)) {
                $detailList = implode(', ', array_map('e', array_unique($matchedDetails)));
                $reply = "Dạ, theo đặc điểm chi tiết <b>{$detailList}</b>, nội dung khớp chính xác nhất là:<br><br>"
                    . $stageInfoHtml . "<br>";
            } else {
                $reply = "Dạ, nội dung anh/chị nhắn liên quan đến các giai đoạn phát triển sau:<br><br>"
                    . $stageInfoHtml . "<br>";
            }

            $products = DB::table('SANPHAM')->whereIn('GDPT_MA', $stageCodes)->limit($limit)->get();

            if ($products->isNotEmpty()) {
                $reply .= "Gợi ý sản phẩm phù hợp:<br>" . $this->renderProductList($products);
            } else {
                $reply .= "Hiện shop đang cập nhật thêm sản phẩm cho giai đoạn này ạ! ❤️";
            }

            return response()->json(['reply' => $reply]);
        }

        // 5. Nếu người dùng có ý định tìm/mua sản phẩm rõ ràng nhưng CSDL không có sản phẩm nào khớp
        $isGeneralQuestion = Str::contains($plainMsg, [
            'co nen', 'lam sao', 'tai sao', 'vi sao', 'la gi', 'nhu the nao'
        ]);

        if ($hasProductIntent && !$isGeneralQuestion && $cleanKeyword !== '' && mb_strlen($cleanKeyword) > 1) {
            return response()->json([
                'reply' => "Dạ, rất tiếc shop không tìm thấy sản phẩm phù hợp với từ khóa <b>" . e($cleanKeyword) . "</b> ạ. Anh/chị thử tìm từ khóa khác hoặc xem thêm tại danh mục nhé!"
            ]);
        }

        // 6. Không có dữ liệu phù hợp trong CSDL -> Gửi câu hỏi đến AI Gemini
        return response()->json(['reply' => $this->askExternalAI($message)]);
    }

    private function searchProducts(string $cleanKeyword, ?string $genderFilter, int $limit = 5): array
    {
        $keywords = preg_split('/\s+/', trim($cleanKeyword), -1, PREG_SPLIT_NO_EMPTY);
        $keywords = array_values(array_filter($keywords, fn($w) => mb_strlen($w) >= 2));

        if (empty($keywords) && $genderFilter !== null) {
            return DB::table('SANPHAM')
                ->whereIn('SP_GIOITINH', [$genderFilter, 'Cả hai'])
                ->orderByRaw("CASE WHEN SP_GIOITINH = ? THEN 0 ELSE 1 END", [$genderFilter])
                ->limit($limit)
                ->pluck('SP_MA')
                ->toArray();
        }

        if (empty($keywords)) {
            return [];
        }

        $allProducts = DB::table('SANPHAM')
            ->select('SP_MA', 'SP_TEN', 'SP_MOTA', 'SP_GIOITINH')
            ->get();

        return $allProducts->map(function ($item) use ($cleanKeyword, $keywords, $genderFilter) {
            $tenPlain = $this->removeAccents(mb_strtolower($item->SP_TEN ?? ''));
            $motaPlain = $this->removeAccents(mb_strtolower($item->SP_MOTA ?? ''));
            $combined = trim($tenPlain . ' ' . $motaPlain);

            if ($combined === '') {
                return null;
            }

            if ($genderFilter !== null && $item->SP_GIOITINH !== 'Cả hai' && $item->SP_GIOITINH !== $genderFilter) {
                return null;
            }

            $score = 0;

            if ($tenPlain === $cleanKeyword) {
                $score += 500;
            }

            if (Str::contains($tenPlain, $cleanKeyword)) {
                $score += 200 + mb_strlen($cleanKeyword);
            }
            if (Str::contains($motaPlain, $cleanKeyword)) {
                $score += 120 + mb_strlen($cleanKeyword);
            }

            if (count($keywords) >= 2) {
                for ($i = 0; $i < count($keywords) - 1; $i++) {
                    $bigram = $keywords[$i] . ' ' . $keywords[$i + 1];
                    if (Str::contains($tenPlain, $bigram)) {
                        $score += 70;
                    } elseif (Str::contains($motaPlain, $bigram)) {
                        $score += 45;
                    }
                }
            }

            $matchedTokens = 0;
            foreach ($keywords as $kw) {
                $inTen = Str::contains($tenPlain, $kw);
                $inMota = Str::contains($motaPlain, $kw);

                if ($inTen || $inMota) {
                    $matchedTokens++;
                    if ($inTen) {
                        $score += 25;
                    }
                    if ($inMota) {
                        $score += 15;
                    }
                }
            }

            $totalTokens = count($keywords);
            if ($totalTokens === 1 && $matchedTokens < 1) {
                return null;
            }
            if ($totalTokens >= 2 && $score < 120 && $matchedTokens < ceil($totalTokens * 0.6)) {
                return null;
            }

            if ($score === 0) {
                return null;
            }

            if ($genderFilter !== null && $item->SP_GIOITINH === $genderFilter) {
                $score += 15;
            }

            return [
                'id' => $item->SP_MA,
                'score' => $score,
            ];
        })
        ->filter()
        ->sortByDesc('score')
        ->take($limit)
        ->pluck('id')
        ->values()
        ->toArray();
    }

    private function extractGender(string $plainMsg): ?string
    {
        if (Str::contains($plainMsg, ['be trai', 'cho trai', 'con trai'])) {
            return 'Bé trai';
        }
        if (Str::contains($plainMsg, ['be gai', 'cho gai', 'con gai'])) {
            return 'Bé gái';
        }
        return null;
    }

    private function findMatchingStages(string $plainMsg): array
    {
        $stopWords = [
            'va', 'cho', 'cua', 'la', 'co', 'cac', 'nhung', 'voi', 'o', 'den', 'tu',
            'thi', 'ma', 'hay', 'hoac', 'duoc', 'bi', 'dang', 'rat', 'nhieu', 'it',
            'tim', 'mua', 'xem', 'san', 'pham', 'sp', 'em', 'anh', 'chi', 'shop', 've',
            'cach', 'bao', 'quan', 'ben', 'dep', 'lam', 'sao', 'gi', 'nao', 'do', 'choi'
        ];

        $devContextKeywords = [
            'giai doan', 'phat trien', 'dac diem', 'tu van', 'thang', 'tuoi',
            'tap bo', 'tap di', 'ngoi vung', 'giac quan', 'van dong', 'ngon ngu',
            'tu duy', 'nhan thuc', 'ky nang', 'thanh thieu nien', 'so sinh', 'nhi dong'
        ];

        $hasDevContext = Str::contains($plainMsg, $devContextKeywords);
        if (!$hasDevContext) {
            return ['stages' => collect(), 'details' => [], 'is_detailed' => false];
        }

        $msgTokens = preg_split('/\s+/', trim($plainMsg), -1, PREG_SPLIT_NO_EMPTY);
        $msgTokens = array_values(array_filter($msgTokens, function ($t) use ($stopWords) {
            return mb_strlen($t) >= 2 && !in_array($t, $stopWords, true);
        }));

        if (empty($msgTokens)) {
            return ['stages' => collect(), 'details' => [], 'is_detailed' => false];
        }

        $cleanMsgPhrase = implode(' ', $msgTokens);
        $allDetails = [];
        $hasSpecificPhraseMatch = false;

        $scoredStages = DB::table('GIAIDOANPHATTRIEN')->get()->map(function ($gd) use (
            $plainMsg,
            $msgTokens,
            $cleanMsgPhrase,
            $stopWords,
            &$allDetails,
            &$hasSpecificPhraseMatch
        ) {
            $motaOrig = trim((string) ($gd->GDPT_MOTA ?? ''));
            $tenOrig = trim((string) ($gd->GDPT_TEN ?? ''));
            $motaPlain = $this->removeAccents(mb_strtolower($motaOrig));
            $tenPlain = $this->removeAccents(mb_strtolower($tenOrig));
            $combinedPlain = trim($motaPlain . ' ' . $tenPlain);

            if ($combinedPlain === '') {
                return null;
            }

            $score = 0;
            $stageDetails = [];

            $rawClauses = preg_split('/,|(?:\s+và\s+)/iu', $motaOrig);
            $plainClauses = preg_split('/,|(?:\s+va\s+)/u', $motaPlain);

            foreach ($plainClauses as $idx => $clausePlain) {
                $clauseClean = trim(preg_replace('/\s+/', ' ', preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $clausePlain)));
                $rawClauseClean = trim(preg_replace('/\s+/', ' ', preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $rawClauses[$idx] ?? '')));

                if (mb_strlen($clauseClean) >= 6 && Str::contains($plainMsg, $clauseClean)) {
                    $score += 130 + mb_strlen($clauseClean);
                    $hasSpecificPhraseMatch = true;
                    if ($rawClauseClean !== '') {
                        $stageDetails[] = $rawClauseClean;
                    }
                } elseif (mb_strlen($cleanMsgPhrase) >= 6 && Str::contains($clauseClean, $cleanMsgPhrase)) {
                    $score += 110 + mb_strlen($cleanMsgPhrase);
                    $hasSpecificPhraseMatch = true;
                    if ($rawClauseClean !== '') {
                        $stageDetails[] = $rawClauseClean;
                    }
                }
            }

            if (!$hasSpecificPhraseMatch && mb_strlen($cleanMsgPhrase) >= 5 && Str::contains($combinedPlain, $cleanMsgPhrase)) {
                $score += 75 + mb_strlen($cleanMsgPhrase);
            }

            if (count($msgTokens) >= 2) {
                for ($i = 0; $i < count($msgTokens) - 1; $i++) {
                    $bigram = $msgTokens[$i] . ' ' . $msgTokens[$i + 1];
                    if (Str::contains($combinedPlain, $bigram)) {
                        $score += 35;
                    }
                }
            }

            $stageWords = preg_split('/[^\p{L}\p{N}]+/u', $combinedPlain, -1, PREG_SPLIT_NO_EMPTY);
            $stageKeywords = array_values(array_filter($stageWords, function ($w) use ($stopWords) {
                return mb_strlen($w) >= 2 && !in_array($w, $stopWords, true);
            }));

            foreach ($msgTokens as $token) {
                if (in_array($token, $stageKeywords, true)) {
                    $score += 12;
                }
            }

            if ($score < 40) {
                return null;
            }

            foreach ($stageDetails as $d) {
                $allDetails[] = $d;
            }

            return [
                'stage' => $gd,
                'score' => $score,
            ];
        })->filter();

        if ($scoredStages->isEmpty()) {
            return ['stages' => collect(), 'details' => [], 'is_detailed' => false];
        }

        $maxScore = $scoredStages->max('score');
        $isDetailed = $hasSpecificPhraseMatch && $maxScore >= 110;

        if ($isDetailed) {
            $scoredStages = $scoredStages->filter(fn ($item) => $item['score'] >= 110);
        }

        $stages = $scoredStages->sortByDesc('score')->pluck('stage')->values();

        return [
            'stages' => $stages,
            'details' => $allDetails,
            'is_detailed' => $isDetailed,
        ];
    }

    private function extractSearchKeyword($plainMsg)
    {
        $text = preg_replace('/\b\d+\s*(sp|san pham|mon|do choi)\b/u', ' ', $plainMsg);

        $phraseStopWords = [
            'gia bao nhieu', 'cho xem', 'muon xem', 'do choi', 'san pham',
            'hinh anh', 'bao nhieu', 'giai doan', 'goi y', 'be trai', 'be gai', 'cho be'
        ];
        $wordStopWords = [
            'nhung', 'cua', 'tim', 'mua', 'xem', 'gia', 'shop', 'co', 'cac',
            'sp', 'oi', 'a', 'nhe', 'em', 'anh', 'chi', 'cho', 'be', 'mon', 'cai', 'bo'
        ];

        $text = str_replace($phraseStopWords, ' ', $text);
        $tokens = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $filtered = array_values(array_filter($tokens, function ($word) use ($wordStopWords) {
            return !in_array($word, $wordStopWords, true);
        }));

        return trim(implode(' ', $filtered));
    }

    // ==========================================
    // CÁC HÀM TRUY VẤN CSDL
    // ==========================================
    private function getPromotionsReply()
    {
        $promos = DB::table('KHUYENMAI')->where('KM_TGKT', '>=', date('Y-m-d'))->get();
        if ($promos->isEmpty()) {
            return "Dạ hiện chưa có ưu đãi mới, anh/chị theo dõi website để cập nhật sớm nhất nhé! ❤️";
        }
        $reply = "Dạ, các chương trình khuyến mãi hiện có ạ:<br><br>";
        foreach ($promos as $km) {
            $reply .= "🎉 <b>" . e($km->KM_TEN) . "</b> (" . date('d/m/Y', strtotime($km->KM_TGBD)) . " - " . date('d/m/Y', strtotime($km->KM_TGKT)) . ")<br>";
        }
        return $reply . "<br>Xem chi tiết tại mục Khuyến Mãi trên menu ạ!";
    }

    private function getBrandsReply()
    {
        $brands = DB::table('NHASANXUAT')->pluck('NSX_TEN')->toArray();
        return !empty($brands)
            ? "Dạ, shop phân phối chính hãng các thương hiệu: <b>" . implode(', ', array_map('e', $brands)) . "</b> ạ! ❤️"
            : "Dạ shop chuyên cung cấp các thương hiệu đồ chơi an toàn, chất lượng cho bé ạ!";
    }

    private function getShippingReply()
    {
        $shippers = DB::table('NHAVANCHUYEN')->get();
        if ($shippers->isEmpty()) {
            return "Dạ shop hỗ trợ giao hàng toàn quốc ạ!";
        }
        $reply = "Dạ, các đơn vị vận chuyển của shop ạ:<br><br>";
        foreach ($shippers as $s) {
            $reply .= "🚚 <b>" . e($s->NVC_TEN) . "</b>: từ " . number_format($s->NVC_CHIPHI, 0, ',', '.') . " đ<br>";
        }
        return $reply . "<br>Shop giao hàng tận nơi nhanh chóng ạ! 📦";
    }

    private function getPaymentReply()
    {
        $payments = DB::table('PHUONGTHUCTHANHTOAN')->pluck('PTTT_TEN')->toArray();
        return !empty($payments)
            ? "Dạ, shop hỗ trợ các hình thức thanh toán:<br>- " . implode('<br>- ', array_map('e', $payments))
            : "Dạ shop hỗ trợ thanh toán COD và Chuyển khoản ngân hàng ạ!";
    }

    // ==========================================
    // KẾT NỐI GEMINI AI
    // ==========================================
    private function askExternalAI($userMessage)
    {
        $apiKey = trim((string) (config('services.gemini.key') ?: env('GEMINI_API_KEY', '')));
        if ($apiKey === '') {
            Log::warning('Gemini API key is missing.');
            return "Dạ, hệ thống AI chưa được cấu hình. Anh/chị thử lại sau nhé! ❤️";
        }

        $promos = DB::table('KHUYENMAI')->where('KM_TGKT', '>=', date('Y-m-d'))->pluck('KM_TEN')->implode('; ');
        $brands = DB::table('NHASANXUAT')->pluck('NSX_TEN')->implode(', ');
        $categories = DB::table('LOAISANPHAM')->pluck('LSP_TEN')->implode(', ');

        $systemContext = "Bạn là trợ lý ảo thân thiện của cửa hàng đồ chơi trẻ em tại Cần Thơ.\n"
            . "- Địa chỉ: Đường 3/2, Ninh Kiều, Cần Thơ. SĐT: 0123 456 789. Email: tienb2203478@student.ctu.edu.vn. Giờ mở cửa: 7:00 - 21:00 (T2-CN).\n"
            . "- Khuyến mãi: {$promos} | Thương hiệu: {$brands} | Danh mục: {$categories}.\n"
            . "- Xưng em - anh/chị, giọng văn thân thiện, ngắn gọn, dùng emoji phù hợp. Không tự bịa giá hoặc tồn kho.";

        $configuredModel = trim((string) (config('services.gemini.model') ?: env('GEMINI_MODEL', '')));
        $models = array_values(array_unique(array_filter([
            $configuredModel !== '' ? $configuredModel : 'gemini-2.5-flash',
            'gemini-3.1-flash-lite',
            'gemini-3.5-flash-lite',
            'gemini-3.8-flash',
        ])));

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $systemContext]
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $userMessage]
                    ],
                ],
            ],
            'generationConfig' => [
                'maxOutputTokens' => 800,
            ],
        ];

        try {
            foreach ($models as $model) {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

                $http = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $apiKey,
                ])
                ->withOptions([
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ],
                ])
                ->connectTimeout(6)
                ->timeout(12);

                if (app()->environment('local')) {
                    $http = $http->withoutVerifying();
                }

                $response = $http->post($url, $payload);

                if ($response->successful()) {
                    $parts = $response->json('candidates.0.content.parts', []);
                    $aiReply = collect($parts)
                        ->pluck('text')
                        ->filter()
                        ->implode("\n");

                    if (trim($aiReply) !== '') {
                        return $this->formatAiReply($aiReply);
                    }

                    Log::warning('Gemini returned empty response', [
                        'model' => $model,
                        'body' => $response->body(),
                    ]);
                } else {
                    Log::error('Gemini HTTP Error', [
                        'model' => $model,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    if (in_array($response->status(), [400, 401, 403], true)) {
                        break;
                    }

                    if (in_array($response->status(), [429, 503], true)) {
                        usleep(300000);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::error('Gemini Exception', [
                'message' => $e->getMessage(),
            ]);
        }

        return "Dạ, hiện tại Gemini AI đang quá tải tạm thời nên chưa phản hồi được. Anh/chị vui lòng thử lại sau giúp em nhé! ❤️";
    }

    private function formatAiReply(string $rawText): string
    {
        $safeText = e(trim($rawText));
        $safeText = preg_replace('/\*\*(.+?)\*\*/s', '<b>$1</b>', $safeText);
        $safeText = preg_replace('/^\s*[\*\-]\s+/m', '• ', $safeText);
        return nl2br($safeText);
    }

    // ==========================================
    // RENDER SẢN PHẨM, BÓC TÁCH TUỔI & BỎ DẤU
    // ==========================================
    private function renderProductList($products)
    {
        if ($products->isEmpty()) {
            return "<p>Hiện tại shop đang cập nhật thêm sản phẩm.</p>";
        }

        $ids = $products->pluck('SP_MA')->toArray();
        $images = DB::table('HINHANHSANPHAM')->whereIn('SP_MA', $ids)->get()->groupBy('SP_MA');
        $prices = DB::table('GIASANPHAM')->whereIn('SP_MA', $ids)->orderBy('TD_NGAY', 'desc')->get()->groupBy('SP_MA');

        $html = "<div class='mt-2'>";
        foreach ($products as $p) {
            $url = route('product') . '?focus_sp=' . urlencode($p->SP_MA);
            $price = ($pr = $prices->get($p->SP_MA)?->first()) ? number_format($pr->GSP_DG, 0, ',', '.') . ' đ' : 'Liên hệ';
            $pImgs = $images->get($p->SP_MA, collect());

            $html .= "<div class='mb-3 border-bottom pb-3'>
                <div class='mb-2'>
                    <a href='{$url}' style='color:black;text-decoration:none;'><b>" . e($p->SP_TEN) . "</b></a> - 
                    <span style='color:#e74c3c;font-weight:bold;'>{$price}</span><br>
                    <small class='text-muted'>Mô tả: " . e(Str::limit($p->SP_MOTA ?? '', 90)) . "</small>
                </div><div style='display:flex;flex-wrap:wrap;gap:8px;'>";

            if ($pImgs->count() > 0) {
                foreach ($pImgs as $img) {
                    $html .= "<img src='" . e(asset($img->HA_DUONGDAN)) . "' style='width:105px;height:105px;object-fit:cover;border-radius:4px;border:1px solid #ddd;'>";
                }
            } else {
                $html .= "<small class='text-muted'>Đang cập nhật hình ảnh</small>";
            }
            $html .= "</div></div>";
        }
        return $html . "</div>";
    }

    private function extractMonths($plainText)
    {
        if (preg_match('/(\d+)\s*(thang|thg|th|m)\b/ui', $plainText, $m)) {
            return (int) $m[1];
        }
        if (preg_match('/(\d+)\s*(tuoi|t)\s*ruoi/ui', $plainText, $m)) {
            return ((int) $m[1] * 12) + 6;
        }
        if (preg_match('/(\d+)[,.](\d+)\s*(tuoi|t)\b/ui', $plainText, $m)) {
            $years = (float) ($m[1] . '.' . $m[2]);
            return (int) round($years * 12);
        }
        if (preg_match('/(\d+)\s*(tuoi|t)\b/ui', $plainText, $m)) {
            return (int) $m[1] * 12;
        }
        return null;
    }

    private function removeAccents($str)
    {
        $str = mb_strtolower($str, 'UTF-8');
        $str = Str::ascii($str);
        return trim(preg_replace('/\s+/', ' ', $str));
    }
}