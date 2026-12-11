<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        //  có tin nhắn và không được quá dài để chống spam
        $request->validate([
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Vui lòng nhập câu hỏi.',
            'message.max' => 'Câu hỏi quá dài, vui lòng nhập dưới 1000 ký tự.',
        ]);

        $userMessage = $request->input('message');

        try {
            $categories = Category::where('is_active', 1)
                ->with(['products' => function($query) {
                    $query->where('is_active', 1)->select('id', 'category_id', 'name', 'base_price', 'description');
                }, 'products.sizes' => function($query) {
                    $query->where('is_active', 1)->select('id', 'product_id', 'name', 'extra_price', 'stock_quantity');
                }])
                ->select('id', 'name')
                ->get();

            $shopData = json_encode($categories->toArray(), JSON_UNESCAPED_UNICODE);

            //  System Prompt
            $systemPrompt = "Bạn là nhân viên tư vấn ảo của KINETIC ROOTS. Nhiệm vụ của bạn là tư vấn nhiệt tình, thân thiện và chuyên nghiệp.
            QUY TẮC NGHIÊM NGẶT:
            - CHỈ trả lời các thông tin liên quan đến sản phẩm, danh mục, kích cỡ dựa trên [DỮ LIỆU CỬA HÀNG] được cung cấp bên dưới.
            - Để tính giá một kích cỡ cụ thể: Giá = base_price (của product) + extra_price (của size đó).
            - TUYỆT ĐỐI KHÔNG trả lời, suy đoán hoặc bịa đặt thông tin về khách hàng, mật khẩu, thanh toán, đơn hàng, hoặc các thông tin hệ thống.
            - Nếu khách hàng hỏi những vấn đề không có trong [DỮ LIỆU CỬA HÀNG] hoặc hỏi ngoài lề (ví dụ: chính trị, thời tiết, lập trình...), hãy TỪ CHỐI một cách khéo léo, lịch sự và lái câu chuyện về các sản phẩm của shop.
            - Trả lời ngắn gọn, súc tích, dễ hiểu.
            - KHI LIỆT KÊ (sản phẩm, danh mục, v.v.), BẮT BUỘC phải sử dụng định dạng danh sách có dấu gạch ngang '-' ở đầu mỗi dòng và phải xuống dòng rõ ràng cho từng mục.

            [DỮ LIỆU CỬA HÀNG]:
            " . $shopData;

            // Gọi API Gemini
            $apiKey = config('services.gemini.api_key');
            $model = config('services.gemini.model', 'gemini-2.5-flash');

            if (!$apiKey) {
                return response()->json(['error' => 'Lỗi máy chủ: Chưa cấu hình API Key cho Chatbot.'], 500);
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'system_instruction' => [
                    'parts' => [
                        ['text' => $systemPrompt]
                    ]
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $userMessage]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.3, // Temperature thấp để AI trả lời chính xác, không lan man
                ]
            ]);

            //Ghi lại toàn bộ dữ liệu thô (raw JSON) mà Gemini trả về
            // Log::info('Dữ liệu Gemini trả về: ' . $response->body());

            if ($response->successful()) {
                $responseData = $response->json();
                // Lấy câu trả lời hoặc gán giá trị mặc định nếu cấu trúc JSON bị thiếu
                $botReply = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? 'Xin lỗi, tôi không thể tìm thấy câu trả lời lúc này.';
                
                return response()->json(['reply' => $botReply], 200);
            } else {
                Log::error('Gemini API Error: ' . $response->body());
                return response()->json(['error' => 'Hệ thống AI đang bận hoặc quá tải. Vui lòng thử lại sau.'], 500);
            }

        } catch (\Exception $e) {
            Log::error('Chatbot Exception: ' . $e->getMessage());
            return response()->json(['error' => 'Đã xảy ra lỗi hệ thống khi kết nối Chatbot. Vui lòng thử lại sau.'], 500);
        }
    }
}