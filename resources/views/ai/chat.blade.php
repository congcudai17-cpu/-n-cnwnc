@extends('layouts.app')

@section('title', $title ?? 'Trợ lý AI')

@section('content')
<style>
  .ai-wrap { max-width: 920px; margin: 0 auto; }
  .ai-hero {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 18px 18px;
    box-shadow: 0 10px 30px rgba(15,23,42,0.06);
  }
  .ai-badge{
    display:inline-flex; align-items:center; gap:8px;
    padding:6px 10px; border-radius:999px;
    background:#f3f4f6; font-size:12px; color:#111827;
  }
  .ai-chat{
    margin-top:14px;
    background:#fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(15,23,42,0.06);
    overflow:hidden;
  }
  #chat-box{
    height: 420px;
    overflow-y: auto;
    padding: 16px;
    background: #f8fafc;
  }
  .msg-row{ display:flex; margin-bottom: 10px; }
  .msg{
    max-width: 78%;
    padding: 10px 12px;
    border-radius: 14px;
    border: 1px solid rgba(15,23,42,0.08);
    word-break: break-word;
    white-space: pre-wrap; /* quan trọng: hiển thị \n */
    line-height: 1.35;
    font-size: 14px;
  }
  .msg-user{ margin-left:auto; background:#dbeafe; }
  .msg-bot{ margin-right:auto; background:#ffffff; }
  .msg-meta{
    font-size: 12px; color:#6b7280; margin-top:4px;
  }
  .ai-input{
    border-top: 1px solid #e5e7eb;
    padding: 12px;
    background:#fff;
  }
  .ai-textarea{
    resize:none;
    min-height: 44px;
    max-height: 140px;
  }
</style>

<div class="ai-wrap">
  <div class="ai-hero">
    <div class="d-flex align-items-start justify-content-between gap-3">
      <div>
        <div class="ai-badge mb-2">
          <span>Chế độ</span>
          <strong>{{ $mode ?? 'booking' }}</strong>
        </div>
        <h3 class="mb-1">{{ $title ?? 'Trợ lý AI' }}</h3>
        <div class="text-muted">{{ $description ?? '' }}</div>
      </div>
      <div class="text-end">
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Về trang chủ</a>
      </div>
    </div>
  </div>

  <div class="ai-chat">
    <div id="chat-box">
      <div class="msg-row">
        <div class="msg msg-bot">
Chào bạn! Mình sẽ hỏi vài câu để hỗ trợ đúng mục tiêu.
Bạn có thể gõ “reset” để làm lại phiên chat.
        </div>
      </div>
    </div>

    <div class="ai-input">
      <form id="chat-form">
        @csrf
        <input type="hidden" id="chat-mode" value="{{ $mode ?? 'booking' }}">

        <div class="d-flex gap-2">
          <textarea
            id="chat-input"
            class="form-control ai-textarea"
            placeholder="Nhập câu hỏi... (Enter để gửi, Shift+Enter để xuống dòng)"
            required
          ></textarea>
          <button class="btn btn-primary" type="submit" style="min-width:96px">Gửi</button>
        </div>

        <div class="msg-meta mt-2">
          Mẹo: nhập rõ triệu chứng/khoa/ngày giờ để AI gợi ý tốt hơn.
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function(){
  const form  = document.getElementById('chat-form');
  const box   = document.getElementById('chat-box');
  const input = document.getElementById('chat-input');
  const mode  = document.getElementById('chat-mode').value;

  function escapeHtml(str){
    return String(str)
      .replaceAll("&","&amp;")
      .replaceAll("<","&lt;")
      .replaceAll(">","&gt;")
      .replaceAll('"',"&quot;")
      .replaceAll("'","&#039;");
  }

  function appendMsg(text, who){
    const row = document.createElement('div');
    row.className = 'msg-row';

    const bubble = document.createElement('div');
    bubble.className = 'msg ' + (who === 'user' ? 'msg-user' : 'msg-bot');

    // giữ xuống dòng + chống XSS
    bubble.innerHTML = escapeHtml(text);

    row.appendChild(bubble);
    box.appendChild(row);
    box.scrollTop = box.scrollHeight;
    return bubble;
  }

  // Enter gửi, Shift+Enter xuống dòng
  input.addEventListener('keydown', function(e){
    if(e.key === 'Enter' && !e.shiftKey){
      e.preventDefault();
      form.requestSubmit();
    }
  });

  // auto grow textarea
  input.addEventListener('input', function(){
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 140) + 'px';
  });

  form.addEventListener('submit', async function(e){
    e.preventDefault();

    const text = input.value.trim();
    if(!text) return;

    appendMsg(text, 'user');
    input.value = '';
    input.style.height = 'auto';

    const loading = appendMsg('Đang trả lời...', 'bot');

    try{
      const res = await fetch("{{ route('ai.chat') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ message: text, mode })
      });

      const data = await res.json();
      loading.innerHTML = escapeHtml(data.reply ?? 'AI chưa có phản hồi.');
      box.scrollTop = box.scrollHeight;
    }catch(err){
      loading.innerHTML = 'Xin lỗi, hệ thống đang bận. Bạn thử lại sau nhé.';
      box.scrollTop = box.scrollHeight;
    }
  });

  // focus luôn để chat nhanh
  setTimeout(()=>input.focus(), 200);
})();
</script>
@endsection
