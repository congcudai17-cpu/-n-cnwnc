@extends('layouts.app')

@section('title', $title ?? 'Trợ lý AI')

@section('content')

<style>
#chat-box {
    height: 350px;
    overflow-y: auto;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
}
.chat-msg {
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 8px;
    max-width: 80%;
}
.chat-user { background: #d1e7ff; align-self: flex-end; }
.chat-bot  { background: #e9ecef; }
</style>

<div class="container">
    <h3 class="mb-2">{{ $title }}</h3>
    <p class="text-muted">{{ $description }}</p>

    <div id="chat-box" class="d-flex flex-column mb-3">
        <div class="chat-msg chat-bot">
            Chào bạn! Bạn cần hỗ trợ đặt lịch khám, tư vấn sức khỏe hay nhắc lịch?
        </div>
    </div>

    <form id="chat-form">
        @csrf
        <div class="input-group">
            <input type="text" id="chat-input" class="form-control" placeholder="Nhập câu hỏi..." required>
            <button class="btn btn-primary">Gửi</button>
        </div>
    </form>
</div>

<script>
document.getElementById('chat-form').addEventListener('submit', function(e){
    e.preventDefault();

    let text = document.getElementById('chat-input').value;
    let box  = document.getElementById('chat-box');

    // hiển thị user
    box.innerHTML += `<div class="chat-msg chat-user">${text}</div>`;
    document.getElementById('chat-input').value = "";

    fetch("{{ route('ai.assistant.send') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(data => {
        box.innerHTML += `<div class="chat-msg chat-bot">${data.reply}</div>`;
        box.scrollTop = box.scrollHeight;
    });
});
</script>

@endsection
