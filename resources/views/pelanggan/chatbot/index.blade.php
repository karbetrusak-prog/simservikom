@extends('layouts.app')

@section('content')

<style>
    .chatbot-page {
        color: #263238;
    }

    .chatbot-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
        overflow: hidden;
    }

    .chatbot-header {
        background: #065f46;
        color: white;
        padding: 18px 22px;
    }

    .chatbot-body {
        height: 440px;
        overflow-y: auto;
        padding: 22px;
        background: #f8fafc;
    }

    .chat-message {
        display: flex;
        margin-bottom: 18px;
    }

    .chat-message.pelanggan {
        justify-content: flex-end;
    }

    .chat-message.bot {
        justify-content: flex-start;
    }

    .chat-bubble {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 14px;
        line-height: 1.6;
        white-space: pre-line;
        word-break: break-word;
    }

    .chat-message.bot .chat-bubble {
        background: #e8f1ff;
        color: #263238;
        border-top-left-radius: 4px;
    }

    .chat-message.pelanggan .chat-bubble {
        background: #d1fae5;
        color: #064e3b;
        border-top-right-radius: 4px;
    }

    .chatbot-footer {
        padding: 18px;
        border-top: 1px solid #e5e7eb;
        background: white;
    }

    .chatbot-input {
        border-radius: 10px;
        padding: 12px 15px;
    }

    .chatbot-send {
        background: #059669;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 22px;
        font-weight: 600;
        transition: .2s;
    }

    .chatbot-send:hover {
        background: #047857;
        color: white;
    }

    .chatbot-send:disabled {
        background: #6ee7b7;
        cursor: not-allowed;
    }

    .quick-question {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 12px;
        margin: 4px;
        transition: .2s;
    }

    .quick-question:hover {
        background: #d1fae5;
    }

    /* Loading bubble di dalam chat */
    .chat-loading {
        display: flex;
        justify-content: flex-start;
        margin-bottom: 18px;
    }

    .chat-loading .chat-bubble {
        background: #e8f1ff;
        color: #263238;
        border-top-left-radius: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .typing-dots {
        display: inline-flex;
        gap: 4px;
        margin-top: 4px;
    }

    .typing-dots span {
        width: 6px;
        height: 6px;
        background: #065f46;
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
    }

    .typing-dots span:nth-child(1) { animation-delay: 0s; }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
        30% { transform: translateY(-4px); opacity: 1; }
    }

    /* Disclaimer profesional */
    .chatbot-disclaimer {
        padding: 10px 18px;
        background: #f8fafc;
        border-top: 1px solid #e5e7eb;
        font-size: 11.5px;
        color: #64748b;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.5;
    }

    .chatbot-disclaimer i {
        color: #059669;
        margin-top: 1px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .chatbot-body {
            height: 400px;
            padding: 15px;
        }

        .chat-bubble {
            max-width: 90%;
        }

        .chatbot-footer {
            padding: 12px;
        }

        .chatbot-send {
            padding: 10px 14px;
        }

        .chatbot-disclaimer {
            padding: 8px 12px;
            font-size: 11px;
        }
    }
</style>

<div class="container-fluid chatbot-page">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Chatbot SIMSERVIKOM</h4>
        <p class="text-muted mb-0">
            Pusat informasi layanan servis dan bantuan kendala sistem.
        </p>
    </div>

    <div class="chatbot-card">

        <div class="chatbot-header">
            <div class="d-flex align-items-center">
                <i class="fas fa-robot fa-2x me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Chatbot SIMSERVIKOM</h5>
                    <small>Tanyakan informasi layanan servis atau kendala penggunaan sistem.</small>
                </div>
            </div>
        </div>

        <div class="chatbot-body" id="chatbotBody">

            @forelse($messages as $message)
                <div class="chat-message {{ $message->sender }}">
                    <div class="chat-bubble">
                        @if($message->sender === 'bot')
                            <strong>Chatbot SIMSERVIKOM</strong>
                            <br>
                        @endif

                        {{ $message->message }}

                        <div class="text-muted mt-2" style="font-size: 10px;">
                            {{ \Carbon\Carbon::parse($message->created_at)->format('H:i') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted">
                    Belum ada percakapan.
                </div>
            @endforelse

            {{-- Placeholder loading yang akan diisi oleh JS --}}
            <div id="loadingContainer"></div>

        </div>

        <div class="chatbot-footer">

            <div class="mb-3">
                <small class="fw-bold text-muted">Pertanyaan populer:</small>
                <div class="mt-2">
                    <form action="{{ route('pelanggan.chatbot.send') }}" method="POST" class="d-inline chatbot-form">
                        @csrf
                        <button type="submit" name="message" value="Bagaimana cara mengajukan servis?" class="quick-question">
                            <i class="fas fa-file-alt me-1"></i> Cara Pengajuan Servis
                        </button>
                    </form>

                    <form action="{{ route('pelanggan.chatbot.send') }}" method="POST" class="d-inline chatbot-form">
                        @csrf
                        <button type="submit" name="message" value="Bagaimana cara melihat status servis?" class="quick-question">
                            <i class="fas fa-clipboard-list me-1"></i> Status Servis
                        </button>
                    </form>

                    <form action="{{ route('pelanggan.chatbot.send') }}" method="POST" class="d-inline chatbot-form">
                        @csrf
                        <button type="submit" name="message" value="Saya gagal login" class="quick-question">
                            <i class="fas fa-lock me-1"></i> Kendala Login
                        </button>
                    </form>

                    <form action="{{ route('pelanggan.chatbot.send') }}" method="POST" class="d-inline chatbot-form">
                        @csrf
                        <button type="submit" name="message" value="Saya gagal mengajukan servis" class="quick-question">
                            <i class="fas fa-exclamation-circle me-1"></i> Kendala Pengajuan
                        </button>
                    </form>
                </div>
            </div>

            <form action="{{ route('pelanggan.chatbot.send') }}" method="POST" id="chatbotMainForm">
                @csrf
                <div class="d-flex gap-2">
                    <input type="text"
                           name="message"
                           id="chatbotInput"
                           class="form-control chatbot-input"
                           placeholder="Ketik pertanyaan atau kendala Anda..."
                           maxlength="2000"
                           autocomplete="off"
                           required>
                    <button type="submit" class="chatbot-send" id="chatbotSendBtn">
                        <i class="fas fa-paper-plane me-1"></i>
                        Kirim
                    </button>
                </div>
            </form>

        </div>

        {{-- Disclaimer profesional --}}
        <div class="chatbot-disclaimer">
            <i class="fas fa-circle-info"></i>
            <span>
                Chatbot ini menggunakan teknologi AI dan dapat melakukan kesalahan.
                Mohon verifikasi informasi penting dengan petugas SIMSERVIKOM.
            </span>
        </div>

    </div>

</div>

{{-- Scroll otomatis ke pesan terbaru --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatbotBody = document.getElementById('chatbotBody');
        if (chatbotBody) {
            chatbotBody.scrollTop = chatbotBody.scrollHeight;
        }
    });
</script>

{{-- Loading state saat form dikirim --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainForm = document.getElementById('chatbotMainForm');
        const input = document.getElementById('chatbotInput');
        const sendBtn = document.getElementById('chatbotSendBtn');
        const loadingContainer = document.getElementById('loadingContainer');
        const chatbotBody = document.getElementById('chatbotBody');

        function showLoading(userMessage) {
            // Tambahkan bubble pelanggan sementara
            const userBubble = document.createElement('div');
            userBubble.className = 'chat-message pelanggan';
            userBubble.innerHTML = `
                <div class="chat-bubble">
                    ${userMessage.replace(/</g, '&lt;').replace(/>/g, '&gt;')}
                </div>
            `;
            loadingContainer.appendChild(userBubble);

            // Tambahkan bubble loading bot
            const loadingBubble = document.createElement('div');
            loadingBubble.className = 'chat-loading';
            loadingBubble.innerHTML = `
                <div class="chat-bubble">
                    <strong>Chatbot SIMSERVIKOM</strong>
                    <div class="typing-dots">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            `;
            loadingContainer.appendChild(loadingBubble);

            chatbotBody.scrollTop = chatbotBody.scrollHeight;

            // Nonaktifkan tombol saja, JANGAN nonaktifkan input sebelum data terkirim!
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Mengirim...';
        }

        if (mainForm) {
            mainForm.addEventListener('submit', function (event) {
                const message = input.value.trim();
                if (message.length === 0) {
                    event.preventDefault();
                    return;
                }
                showLoading(message);
            });
        }

        document.querySelectorAll('.chatbot-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const btn = form.querySelector('button');
                const message = btn ? (btn.value || '') : '';
                if (message.trim().length === 0) {
                    event.preventDefault();
                    return;
                }
                showLoading(message);
            });
        });
    });
</script>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Notifikasi berhasil
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#059669',
                timer: 2500,
                timerProgressBar: true
            });
        @endif

        // Info ringan jika ada pesan khusus (misal input kosong)
        @if(session('chatbot_info'))
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: @json(session('chatbot_info')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#059669',
                timer: 2500,
                timerProgressBar: true
            });
        @endif

    });
</script>

@endsection