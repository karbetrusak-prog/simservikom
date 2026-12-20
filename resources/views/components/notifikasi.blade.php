
@php
    $popup = null;

    if (session('success')) {
        $popup = [
            'title' => 'Berhasil!',
            'message' => session('success'),
            'icon' => 'bi-check-circle-fill',
            'color' => '#16834b',
            'background' => '#e8f8ee',
            'button' => '#16834b'
        ];
    } elseif (session('error')) {
        $popup = [
            'title' => 'Gagal!',
            'message' => session('error'),
            'icon' => 'bi-x-circle-fill',
            'color' => '#dc3545',
            'background' => '#fff0f0',
            'button' => '#dc3545'
        ];
    } elseif (session('warning')) {
        $popup = [
            'title' => 'Perhatian!',
            'message' => session('warning'),
            'icon' => 'bi-exclamation-triangle-fill',
            'color' => '#d69a18',
            'background' => '#fff8e7',
            'button' => '#d69a18'
        ];
    } elseif (session('info')) {
        $popup = [
            'title' => 'Informasi',
            'message' => session('info'),
            'icon' => 'bi-info-circle-fill',
            'color' => '#1685a5',
            'background' => '#eaf8fc',
            'button' => '#1685a5'
        ];
    }
@endphp

@if($popup)
<div class="sim-popup-overlay" id="simPopup">
    <div class="sim-popup-box" role="dialog" aria-modal="true">

        <div class="sim-popup-icon"
             style="color:{{ $popup['color'] }};
                    background:{{ $popup['background'] }};">
            <i class="bi {{ $popup['icon'] }}"></i>
        </div>

        <h4>{{ $popup['title'] }}</h4>

        <p>{{ $popup['message'] }}</p>

        <button type="button"
                class="sim-popup-button"
                style="background:{{ $popup['button'] }};"
                onclick="tutupPopup()">
            OK, Mengerti
        </button>

    </div>
</div>
@endif

@if($errors->any())
<div class="sim-popup-overlay" id="simPopup">
    <div class="sim-popup-box" role="alertdialog" aria-modal="true">

        <div class="sim-popup-icon"
             style="color:#dc3545;background:#fff0f0;">
            <i class="bi bi-exclamation-circle-fill"></i>
        </div>

        <h4>Periksa Kembali!</h4>

        <div class="sim-popup-errors">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>

        <button type="button"
                class="sim-popup-button"
                style="background:#dc3545;"
                onclick="tutupPopup()">
            Perbaiki Data
        </button>

    </div>
</div>
@endif

<style>
.sim-popup-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(12, 27, 19, .58);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    animation: popupFade .25s ease;
}

.sim-popup-box {
    width: 100%;
    max-width: 400px;
    padding: 32px 28px 27px;
    background: #fff;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 20px 65px rgba(0,0,0,.20);
    animation: popupScale .35s cubic-bezier(.2,.8,.2,1);
}

.sim-popup-icon {
    width: 78px;
    height: 78px;
    border-radius: 50%;
    margin: 0 auto 17px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 38px;
}

.sim-popup-box h4 {
    font-size: 22px;
    font-weight: 800;
    color: #243b2e;
    margin-bottom: 10px;
}

.sim-popup-box > p {
    color: #69766e;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 23px;
}

.sim-popup-errors p {
    color: #69766e;
    font-size: 13px;
    margin-bottom: 7px;
}

.sim-popup-button {
    width: 100%;
    padding: 12px;
    color: #fff;
    border: none;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 700;
    transition: .25s ease;
}

.sim-popup-button:hover {
    filter: brightness(.90);
    transform: translateY(-2px);
    box-shadow: 0 5px 13px rgba(0,0,0,.13);
}

@keyframes popupFade {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes popupScale {
    from {
        opacity: 0;
        transform: scale(.80) translateY(15px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}
</style>

<script>
function tutupPopup() {
    const popup = document.getElementById('simPopup');

    if (popup) {
        popup.style.transition = 'opacity .2s ease';
        popup.style.opacity = '0';

        setTimeout(() => {
            popup.remove();
        }, 200);
    }
}

// Tutup otomatis setelah 5 detik
document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('simPopup');

    if (popup) {
        setTimeout(function () {
            tutupPopup();
        }, 5000);
    }
});
</script>
