import './bootstrap';

const menuToggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.navigation');

menuToggle?.addEventListener('click', () => {
    const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
    navigation?.classList.toggle('is-open', !isOpen);
});

document.querySelectorAll('.filter-button').forEach((button) => {
    button.addEventListener('click', () => {
        const filter = button.dataset.filter;

        document.querySelectorAll('.filter-button').forEach((item) => {
            const active = item === button;
            item.classList.toggle('active', active);
            item.setAttribute('aria-pressed', String(active));
        });

        document.querySelectorAll('.gallery-item').forEach((item) => {
            item.hidden = filter !== 'all' && item.dataset.category !== filter;
        });
    });
});

const galleryModal = document.querySelector('.gallery-modal');
const modalImage = galleryModal?.querySelector('img');
const modalCaption = galleryModal?.querySelector('p');

document.querySelectorAll('.gallery-item').forEach((item) => {
    item.addEventListener('click', () => {
        if (!galleryModal || !modalImage || !modalCaption) return;

        modalImage.src = item.dataset.image;
        modalImage.alt = item.dataset.title;
        modalCaption.textContent = item.dataset.title;
        galleryModal.showModal();
    });
});

galleryModal?.querySelector('.modal-close')?.addEventListener('click', () => galleryModal.close());
galleryModal?.addEventListener('click', (event) => {
    if (event.target === galleryModal) galleryModal.close();
});

document.querySelector('#contact-form')?.addEventListener('submit', (event) => {
    event.preventDefault();

    const form = event.currentTarget;
    if (!(form instanceof HTMLFormElement) || !form.reportValidity()) return;

    const values = new FormData(form);
    const name = String(values.get('name')).trim();
    const phone = String(values.get('phone')).trim();
    const topic = String(values.get('topic')).trim();
    const message = String(values.get('message')).trim();
    const text = [
        'Halo, saya ingin bertanya tentang Nav Kost Blitar.',
        '',
        `Nama: ${name}`,
        phone ? `Nomor WhatsApp: ${phone}` : null,
        `Topik: ${topic}`,
        `Pertanyaan: ${message}`,
    ].filter(Boolean).join('\n');

    window.open(window.navKostWhatsApp(text), '_blank', 'noopener,noreferrer');
});
