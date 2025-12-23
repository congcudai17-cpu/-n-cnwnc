<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MedicalRecord;

class AIController extends Controller
{
    // 1) Trợ lý AI đặt lịch
    public function assistantBooking()
    {
        return view('ai.chat', [
            'title'       => 'Trợ lý AI đặt lịch khám',
            'description' => 'Gợi ý bác sĩ/chuyên khoa và khung giờ phù hợp dựa trên nhu cầu của bạn.',
            'mode'        => 'booking',
        ]);
    }

    // 2) Khám tổng quát thông minh
    public function smartCheckup()
    {
        return view('ai.chat', [
            'title'       => 'Khám sức khỏe tổng quát thông minh',
            'description' => 'Hỏi nhanh vài câu để gợi ý gói khám định kỳ phù hợp.',
            'mode'        => 'checkup',
        ]);
    }

    // 3) Tư vấn trực tuyến
    public function consult()
    {
        return view('ai.chat', [
            'title'       => 'Tư vấn sức khỏe trực tuyến bằng AI',
            'description' => 'Mô tả triệu chứng để nhận gợi ý hướng xử lý ban đầu và cảnh báo dấu hiệu nguy hiểm.',
            'mode'        => 'consult',
        ]);
    }

    // 4) Nhắc lịch & quản lý hồ sơ
    public function reminder()
    {
        return view('ai.chat', [
            'title'       => 'Nhắc lịch tái khám & quản lý hồ sơ',
            'description' => 'Tra cứu lịch tái khám (nếu có), nhắc uống thuốc/nhắc tái khám theo yêu cầu.',
            'mode'        => 'reminder',
        ]);
    }

    // API chat chung
    public function chat(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
            'mode'    => 'nullable|string',
        ]);

        $mode = $data['mode'] ?? 'booking';
        $msg  = $this->cleanText($data['message']);

        // session state theo mode
        $stateKey = "ai_state.$mode";
        $state = session()->get($stateKey, [
            'step' => 0,
            'data' => [],
        ]);

        // reset nhanh
        if ($this->containsAny($msg, ['reset', 'làm lại', 'xóa', 'clear'])) {
            session()->forget($stateKey);
            return response()->json([
                'reply' => "OK, mình đã reset phiên {$mode}. Bạn hãy nhập lại yêu cầu từ đầu nhé.",
            ]);
        }

        $reply = match ($mode) {
            'booking'  => $this->replyBooking($msg, $state),
            'checkup'  => $this->replyCheckup($msg, $state),
            'consult'  => $this->replyConsult($msg, $state),
            'reminder' => $this->replyReminder($msg, $state),
            default    => $this->replyFallback($msg),
        };

        // lưu state
        session()->put($stateKey, $state);

        return response()->json([
            'reply' => $reply,
        ]);
    }

    // -------------------------
    // MODE: BOOKING
    // -------------------------
    private function replyBooking(string $msg, array &$state): string
    {
        // thu thập thông tin cơ bản
        $this->collect($state, $msg, [
            'speciality' => ['tim mạch','nhi','da liễu','tai mũi họng','răng','sản','phụ khoa','mắt','tiêu hóa','thần kinh','xương khớp','nội','ngoại'],
            'date'       => ['hôm nay','mai','mốt','tuần này','tuần sau','/','-'], // đơn giản
            'time'       => ['sáng','chiều','tối','giờ','h'],
            'location'   => ['hà nội','hcm','tp hcm','đà nẵng','bắc giang','bắc ninh'],
        ]);

        $d = $state['data'];

        // luồng hỏi từng bước
        if (empty($d['speciality'])) {
            $state['step'] = 1;
            return "Bạn muốn khám chuyên khoa nào (ví dụ: tim mạch/da liễu/tai mũi họng…), hoặc bạn mô tả triệu chứng chính?";
        }

        if (empty($d['date'])) {
            $state['step'] = 2;
            return "Bạn muốn khám vào ngày nào? (vd: hôm nay/mai/12-12-2025)";
        }

        if (empty($d['time'])) {
            $state['step'] = 3;
            return "Bạn muốn khám khung giờ nào (sáng/chiều/tối, hoặc ghi rõ giờ ví dụ 9h30)?";
        }

        // chốt gợi ý (demo)
        $state['step'] = 4;
        return "Mình tóm tắt nhu cầu của bạn:\n"
            . "- Chuyên khoa/nhu cầu: {$d['speciality']}\n"
            . "- Ngày: {$d['date']}\n"
            . "- Giờ: {$d['time']}\n"
            . (!empty($d['location']) ? "- Khu vực: {$d['location']}\n" : "")
            . "\nBạn muốn mình gợi ý theo tiêu chí nào trước: (1) gần bạn, (2) rating cao, (3) khám nhanh nhất?";
    }

    // -------------------------
    // MODE: CHECKUP
    // -------------------------
    private function replyCheckup(string $msg, array &$state): string
    {
        $this->collect($state, $msg, [
            'age'    => ['tuổi'],
            'gender' => ['nam','nữ'],
            'goal'   => ['tổng quát','định kỳ','tiền hôn nhân','tiền thai','tầm soát','ung thư'],
        ]);

        $d = $state['data'];

        if (empty($d['age'])) {
            $state['step'] = 1;
            return "Bạn bao nhiêu tuổi? (vd: 22 tuổi)";
        }

        if (empty($d['gender'])) {
            $state['step'] = 2;
            return "Bạn là nam hay nữ?";
        }

        if (empty($d['goal'])) {
            $state['step'] = 3;
            return "Mục tiêu khám của bạn là gì? (tổng quát định kỳ / tầm soát / tiền hôn nhân / tiền thai…)";
        }

        $state['step'] = 4;
        return "Gợi ý gói khám (demo) dựa trên thông tin bạn cung cấp:\n"
            . "- Tuổi: {$d['age']}\n"
            . "- Giới tính: {$d['gender']}\n"
            . "- Mục tiêu: {$d['goal']}\n"
            . "\nBạn có bệnh nền (tiểu đường, huyết áp, dạ dày...) hoặc triệu chứng gần đây không? Nếu có, kể 1–2 ý để mình tinh chỉnh gói khám.";
    }

    // -------------------------
    // MODE: CONSULT
    // -------------------------
    private function replyConsult(string $msg, array &$state): string
    {
        // cảnh báo dấu hiệu nguy hiểm (rất cơ bản)
        if ($this->containsAny($msg, ['đau ngực', 'khó thở', 'ngất', 'liệt', 'co giật', 'chảy máu nhiều'])) {
            return "Mình thấy có dấu hiệu có thể nguy hiểm. Bạn nên đi cơ sở y tế gần nhất hoặc gọi cấp cứu ngay. Nếu được, nói rõ: triệu chứng bắt đầu lúc nào, mức độ, và có bệnh nền không?";
        }

        // hỏi theo khung HPI đơn giản
        $state['step'] = $state['step'] ?? 0;
        $state['data']['last_symptom'] = $msg;

        if (($state['step'] ?? 0) < 1) {
            $state['step'] = 1;
            return "Bạn mô tả giúp mình: triệu chứng này bắt đầu từ khi nào, kéo dài bao lâu, và mức độ (nhẹ/vừa/nặng)?";
        }

        if (($state['step'] ?? 0) < 2) {
            $state['step'] = 2;
            return "Có kèm sốt/đau/ho/tiêu chảy/nôn, hoặc dùng thuốc gì gần đây không?";
        }

        $state['step'] = 3;
        return "Cảm ơn bạn. Với mô tả hiện tại (demo), mình gợi ý:\n"
            . "- Theo dõi thêm 24–48h nếu triệu chứng nhẹ\n"
            . "- Uống đủ nước, nghỉ ngơi, tránh tự ý dùng kháng sinh\n"
            . "- Nếu nặng lên hoặc có sốt cao/khó thở/đau tăng: nên đi khám.\n"
            . "\nBạn muốn mình gợi ý khám chuyên khoa nào phù hợp với triệu chứng bạn vừa nêu?";
    }

    // -------------------------
    // MODE: REMINDER
    // -------------------------
    private function replyReminder(string $msg, array &$state): string
    {
        // Nếu user hỏi lịch tái khám và có đăng nhập -> đọc từ DB
        if ($this->containsAny($msg, ['lịch tái khám', 'tái khám', 'follow up', 'follow-up', 'khi nào tái khám'])) {
            if (!Auth::check()) {
                return "Bạn cần đăng nhập để mình tra lịch tái khám trong hồ sơ. Sau khi đăng nhập, bạn hỏi lại: “lịch tái khám của tôi”.";
            }

            $uid = Auth::id();
            $upcoming = MedicalRecord::where('user_id', $uid)
                ->whereNotNull('follow_up_date')
                ->orderBy('follow_up_date', 'asc')
                ->limit(5)
                ->get(['follow_up_date','notes','diagnosis']);

            if ($upcoming->isEmpty()) {
                return "Mình chưa thấy lịch tái khám trong hồ sơ của bạn. Bạn muốn tạo nhắc lịch mới không? Ví dụ: “nhắc tôi tái khám ngày 20-12 lúc 9h”.";
            }

            $lines = [];
            foreach ($upcoming as $i => $r) {
                $lines[] = ($i+1).") ".$r->follow_up_date
                    .(!empty($r->diagnosis) ? " | Chuẩn đoán: ".$this->short($r->diagnosis) : "")
                    .(!empty($r->notes) ? " | Ghi chú: ".$this->short($r->notes) : "");
            }

            return "Các lịch tái khám sắp tới của bạn:\n" . implode("\n", $lines)
                . "\n\nBạn muốn mình tạo nhắc lịch vào mấy giờ cho lịch gần nhất?";
        }

        // tạo nhắc lịch demo (chưa lưu DB)
        if ($this->containsAny($msg, ['nhắc', 'remind', 'uống thuốc'])) {
            return "OK. Bạn cho mình 3 thông tin để thiết lập nhắc (demo):\n1) Nhắc việc gì (tái khám/uống thuốc)\n2) Ngày nào\n3) Giờ nào";
        }

        return "Bạn muốn mình hỗ trợ phần nào: (1) xem lịch tái khám, (2) tạo nhắc uống thuốc, (3) tóm tắt hồ sơ khám (demo)?";
    }

    private function replyFallback(string $msg): string
    {
        return "Mình đã nhận được: \"$msg\". Bạn hãy chọn chế độ: booking / checkup / consult / reminder để mình hỗ trợ đúng mục tiêu.";
    }

    // -------------------------
    // Helpers
    // -------------------------
    private function cleanText(string $s): string
    {
        $s = strip_tags($s);
        $s = trim($s);
        return mb_substr($s, 0, 1000);
    }

    private function containsAny(string $text, array $needles): bool
    {
        $t = mb_strtolower($text);
        foreach ($needles as $n) {
            if (str_contains($t, mb_strtolower($n))) return true;
        }
        return false;
    }

    private function collect(array &$state, string $msg, array $dictionary): void
    {
        $state['data'] = $state['data'] ?? [];
        $lower = mb_strtolower($msg);

        foreach ($dictionary as $key => $keywords) {
            if (!empty($state['data'][$key])) continue;

            // age: bắt số tuổi đơn giản
            if ($key === 'age') {
                if (preg_match('/(\d{1,3})\s*tuổi/u', $lower, $m)) {
                    $state['data'][$key] = $m[1].' tuổi';
                }
                continue;
            }

            foreach ($keywords as $kw) {
                if ($kw === '/' || $kw === '-') {
                    // date: nếu có dạng 12-12-2025 hoặc 12/12/2025
                    if ($key === 'date' && preg_match('/\b(\d{1,2})[\/\-](\d{1,2})([\/\-](\d{2,4}))?\b/u', $msg, $m)) {
                        $state['data'][$key] = $m[0];
                        break;
                    }
                    continue;
                }

                if (str_contains($lower, mb_strtolower($kw))) {
                    // map values đơn giản
                    $state['data'][$key] = $kw;
                    break;
                }
            }
        }
    }

    private function short(?string $s, int $max = 60): string
    {
        $s = trim((string)$s);
        if ($s === '') return '';
        return mb_strlen($s) > $max ? (mb_substr($s, 0, $max) . '...') : $s;
    }
}
