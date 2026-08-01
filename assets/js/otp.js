/**
 * assets/js/otp.js
 * Menangani interaksi input OTP 6 digit + countdown waktu berlaku.
 */

document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.otp-input');
    const hiddenField = document.getElementById('otp_combined');
    const form = document.getElementById('otp-form');

    // Auto-focus ke kolom berikutnya saat mengetik
    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '').slice(0, 1);
            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
            updateCombinedValue();
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });

        // Dukung paste 6 digit sekaligus
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
            pasted.split('').forEach((char, i) => {
                if (inputs[i]) inputs[i].value = char;
            });
            updateCombinedValue();
            inputs[Math.min(pasted.length, inputs.length - 1)].focus();
        });
    });

    function updateCombinedValue() {
        if (!hiddenField) return;
        hiddenField.value = Array.from(inputs).map((i) => i.value).join('');
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            updateCombinedValue();
            if (hiddenField.value.length !== 6) {
                e.preventDefault();
                alert('Masukkan 6 digit kode OTP dengan lengkap.');
            }
        });
    }

    // ------------------------------------------------------------
    // Countdown waktu berlaku OTP (5 menit) + tombol kirim ulang
    // ------------------------------------------------------------
    const countdownEl = document.getElementById('otp-countdown');
    const resendBtn = document.getElementById('resend-otp-btn');
    const verifyBtn = document.getElementById('verify-otp-btn');
    if (countdownEl) {
        // Ambil sisa waktu ASLI dari server (data-remaining), bukan hardcode 5 menit,
        // supaya timer akurat walau halaman di-reload / dibuka lagi setelah beberapa saat
        let duration = verifyBtn ? parseInt(verifyBtn.dataset.remaining, 10) : 300;
        if (isNaN(duration) || duration < 0) duration = 0;
        resendBtn?.setAttribute('disabled', 'true');

        if (duration <= 0) {
            countdownEl.textContent = 'Kode kedaluwarsa';
            resendBtn?.removeAttribute('disabled');
        }

        const timer = setInterval(() => {
            const minutes = Math.floor(duration / 60);
            const seconds = duration % 60;
            countdownEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

            if (duration <= 0) {
                clearInterval(timer);
                countdownEl.textContent = 'Kode kedaluwarsa';
                resendBtn?.removeAttribute('disabled');
            }
            duration--;
        }, 1000);
    }
});
