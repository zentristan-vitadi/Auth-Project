document.addEventListener("DOMContentLoaded", () => {
    // 1. Fade in and slide up for header elements
    gsap.fromTo(".header-content",
        { y: 20, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.6, stagger: 0.1, ease: "power2.out" }
    );

    // 2. Staggered entrance for the cards
    const cards = document.querySelectorAll(".barang-card");

    if (cards.length > 0) {
        gsap.fromTo(cards,
            { y: 30, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.6, stagger: 0.05, ease: "power2.out", delay: 0.2 }
        );
    }

    // 3. Hover effects (Scale and Shadow)
    cards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            gsap.to(card, {
                scale: 1.02,
                y: -2,
                borderColor: document.documentElement.classList.contains('dark') ? '#3E3E3A' : '#E5E7EB',
                boxShadow: "0 10px 15px -3px rgba(0, 0, 0, 0.1)",
                duration: 0.3,
                ease: "power1.out"
            });
        });

        card.addEventListener("mouseleave", () => {
            gsap.to(card, {
                scale: 1,
                y: 0,
                borderColor: document.documentElement.classList.contains('dark') ? '#2A2A2A' : 'rgba(229, 231, 235, 0.75)',
                boxShadow: "0 1px 2px 0 rgba(0, 0, 0, 0.05)",
                duration: 0.3,
                ease: "power1.out"
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const modalOverlay = document.getElementById('modal-overlay');
    const modalBox = document.getElementById('modal-box');
    const btnAdd = document.getElementById('btn-add');
    const btnCancel = document.getElementById('btn-cancel');
    const btnCloseIcon = document.getElementById('btn-modal-close-icon');

    // 1. Entrance animation for rows
    const rows = document.querySelectorAll('.barang-row');
    if (rows.length > 0) {
        gsap.fromTo(rows,
            { opacity: 0, y: 15 },
            { opacity: 1, y: 0, duration: 0.4, stagger: 0.04, ease: "power1.out" }
        );
    }

    // 2. Function Modal Controls with GSAP
    function openModal() {
        modalOverlay.classList.remove('hidden');
        modalOverlay.classList.add('flex');
        gsap.to(modalBox, {
            opacity: 1,
            scale: 1,
            duration: 0.3,
            ease: "back.out(1.4)"
        });
    }

    function closeModal() {
        gsap.to(modalBox, {
            opacity: 0,
            scale: 0.95,
            duration: 0.2,
            ease: "power2.in",
            onComplete: () => {
                modalOverlay.classList.add('hidden');
                modalOverlay.classList.remove('flex');
            }
        });
    }

    btnAdd?.addEventListener('click', openModal);
    btnCancel?.addEventListener('click', closeModal);
    btnCloseIcon?.addEventListener('click', closeModal);

    // Close on clicking backdrop
    modalOverlay?.addEventListener('click', (e) => {
        if (e.target === modalOverlay) closeModal();
    });
});

const csrfToken = '{{ csrf_token() }}';

document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', () => deleteBarang(btn.dataset.id, btn.closest('.barang-row')));
});

async function deleteBarang(id, row) {
    if (!confirm('Hapus barang ini?')) return;

    const res = await fetch(`/barang/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
    });

    if (res.ok) {
        gsap.to(row, {
            height: 0,
            opacity: 0,
            paddingTop: 0,
            paddingBottom: 0,
            duration: 0.35,
            ease: 'power2.in',
            onComplete: () => row.remove(),
        });
    } else {
        alert('Gagal menghapus barang.');
    }
}