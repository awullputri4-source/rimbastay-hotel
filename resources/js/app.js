import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;
window.QRCode = QRCode;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-qr-text]').forEach((el) => {
        const text = el.getAttribute('data-qr-text');
        if (!text) return;
        QRCode.toString(text, {
            type: 'svg',
            width: 140,
            margin: 1,
            color: {
                dark: '#1B4332',
                light: '#FFFFFF',
            },
        })
            .then((svg) => {
                el.innerHTML = svg;
            })
            .catch(() => {});
    });
});

Alpine.start();
