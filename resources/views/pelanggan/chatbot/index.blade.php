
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
    }
</style>

<div class="container-fluid chatbot-page">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Chatbot SIMSERVIKOM</h4>

        <p class="text-muted mb-0">
            Pusat informasi layanan servis dan bantuan kendala sistem.
        </p>
    </div>

    {{-- Card Chatbot --}}
    <div class="chatbot-card">

        {{-- Header --}}
        <div class="chatbot-header">
            <div class="d-flex align-items-center">

                <i class="fas fa-robot fa-2x me-3"></i>

                <div>
                    <h5 class="fw-bold mb-1">
                        Chatbot SIMSERVIKOM
                    </h5>

                    <small>
                        Tanyakan informasi layanan servis atau kendala
                        penggunaan sistem.
                    </small>
                </div>

            </div>
        </div>

        {{-- Area Percakapan --}}
        <div class="chatbot-body" id="chatbotBody">

            @forelse($messages as $message)

                <div class="chat-message {{ $message->sender }}">

                    <div class="chat-bubble">

                        @if($message->sender === 'bot')
                            <strong>Chatbot SIMSERVIKOM</strong>
                            <br>
                        @endif

                        {{ $message->message }}

                        <div class="text-muted mt-2"
                             style="font-size: 10px;">

                            {{ \Carbon\Carbon::parse($message->created_at)->format('H:i') }}

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center text-muted">
                    Belum ada percakapan.
                </div>

            @endforelse

        </div>

        {{-- Footer Chatbot --}}
        <div class="chatbot-footer">

            {{-- Pertanyaan Populer --}}
            <div class="mb-3">

                <small class="fw-bold text-muted">
                    Pertanyaan populer:
                </small>

                <div class="mt-2">

                    {{-- Cara Pengajuan Servis --}}
                    <form action="{{ route('pelanggan.chatbot.send') }}"
                          method="POST"
                          class="d-inline">

                        @csrf

                        <button type="submit"
                                name="message"
                                value="Bagaimana cara mengajukan servis?"
                                class="quick-question">

                            <i class="fas fa-file-alt me-1"></i>
                            Cara Pengajuan Servis

                        </button>

                    </form>

                    {{-- Status Servis --}}
                    <form action="{{ route('pelanggan.chatbot.send') }}"
                          method="POST"
                          class="d-inline">

                        @csrf

                        <button type="submit"
                                name="message"
                                value="Bagaimana cara melihat status servis?"
                                class="quick-question">

                            <i class="fas fa-clipboard-list me-1"></i>
                            Status Servis

                        </button>

                    </form>

                    {{-- Kendala Login --}}
                    <form action="{{ route('pelanggan.chatbot.send') }}"
                          method="POST"
                          class="d-inline">

                        @csrf

                        <button type="submit"
                                name="message"
                                value="Saya gagal login"
                                class="quick-question">

                            <i class="fas fa-lock me-1"></i>
                            Kendala Login

                        </button>

                    </form>

                    {{-- Kendala Pengajuan --}}
                    <form action="{{ route('pelanggan.chatbot.send') }}"
                          method="POST"
                          class="d-inline">

                        @csrf

                        <button type="submit"
                                name="message"
                                value="Saya gagal mengajukan servis"
                                class="quick-question">

                            <i class="fas fa-exclamation-circle me-1"></i>
                            Kendala Pengajuan

                        </button>

                    </form>

                </div>

            </div>

            {{-- Form Kirim Pesan --}}
            <form action="{{ route('pelanggan.chatbot.send') }}"
                  method="POST">

                @csrf

                <div class="d-flex gap-2">

                    <input type="text"
                           name="message"
                           class="form-control chatbot-input"
                           placeholder="Ketik pertanyaan atau kendala Anda..."
                           maxlength="2000"
                           autocomplete="off"
                           required>

                    <button type="submit"
                            class="chatbot-send">

                        <i class="fas fa-paper-plane me-1"></i>
                        Kirim

                    </button>

                </div>

            </form>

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
                timer: 3000,
                timerProgressBar: true
            });

        @endif

        // Notifikasi error validasi
        @if($errors->any())

            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan!',
                text: @json($errors->first()),
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#dc2626'
            });

        @endif

    });
</script>

@endsection
