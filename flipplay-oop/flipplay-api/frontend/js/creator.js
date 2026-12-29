import { apiFetch } from './api.js';

import {
    clearFieldErrors,
    setFlashMessage,
    showFieldErrors,
    showToast,
    syncCurrentUser
} from './ui.js';

const form = document.querySelector('#media-form');

const list = document.querySelector('#creator-media-list');

const listStatus = document.querySelector('#creator-status');

const submitButton = form?.querySelector('[type="submit"]');

const cancelButton = document.querySelector('#cancel-edit');

let editingId = null;

// ========================================
// HELPER ELEMENT
// ========================================

function element(tag, className, text) {
    const node = document.createElement(tag);

    if (className) {
        node.className = className;
    }

    if (text !== undefined) {
        node.textContent = text;
    }

    return node;
}

// ========================================
// FORM LOADING
// ========================================

function setFormLoading(loading) {
    if (!submitButton) return;

    submitButton.disabled = loading;

    submitButton.textContent = loading
        ? 'Menyimpan...'
        : (
            editingId
                ? 'Simpan Perubahan'
                : 'Terbitkan Konten'
        );
}

// ========================================
// RESET FORM
// ========================================

function resetForm() {
    form.reset();

    editingId = null;

    clearFieldErrors(form);

    cancelButton?.classList.add('hidden');

    setFormLoading(false);

    document.querySelector('#form-heading').textContent =
        'Tambah konten baru';
}

// ========================================
// EDIT MEDIA
// ========================================

function startEdit(media) {
    editingId = media.id;

    form.elements.type.value = media.type || 'anime';

    form.elements.title.value = media.title || '';

    form.elements.year.value = media.year || '';

    form.elements.genres.value =
        Array.isArray(media.genres)
            ? media.genres.join(', ')
            : '';

    form.elements.creator.value = media.creator || '';

    form.elements.total.value = media.total || '';

    // File input dikosongkan.
    form.elements.thumbnail.value = '';

    clearFieldErrors(form);

    cancelButton?.classList.remove('hidden');

    document.querySelector('#form-heading').textContent =
        `Edit: ${media.title}`;

    setFormLoading(false);

    document.querySelector('#media-editor').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

// ========================================
// CREATOR MEDIA ITEM
// ========================================

function buildMediaRow(media) {
    const row = element(
        'article',
        'creator-media-row'
    );

    const cover = element(
        'div',
        'creator-thumb'
    );

    if (media.thumbnail_url) {
        const image = document.createElement('img');

        image.src = media.thumbnail_url;

        image.alt = `Cover ${media.title || 'media'}`;

        image.loading = 'lazy';

        image.addEventListener('error', () => {
            image.remove();
        }, { once: true });

        cover.append(image);

    } else {
        cover.append(
            element(
                'span',
                'cover-fallback small',
                (media.title || 'F').slice(0, 1).toUpperCase()
            )
        );
    }

    const details = element(
        'div',
        'creator-row-details'
    );

    details.append(
        element(
            'strong',
            '',
            media.title || 'Tanpa judul'
        )
    );

    details.append(
        element(
            'span',
            'muted-text',
            `${media.type_label || media.type} · ${media.year || '-'} · ${media.total || 0} item`
        )
    );

    details.append(
        element(
            'span',
            'muted-text',
            Array.isArray(media.genres)
                ? media.genres.join(', ')
                : ''
        )
    );

    const actions = element(
        'div',
        'row-actions'
    );

    // EDIT
    const edit = element(
        'button',
        'button button-quiet button-small',
        'Edit'
    );

    edit.type = 'button';

    edit.addEventListener('click', () => {
        startEdit(media);
    });

    // DELETE
    const remove = element(
        'button',
        'button button-danger button-small',
        'Hapus'
    );

    remove.type = 'button';

    remove.addEventListener('click', async () => {
        const confirmed = window.confirm(
            `Hapus konten "${media.title}"? Tindakan ini tidak dapat dibatalkan.`
        );

        if (!confirmed) return;

        remove.disabled = true;

        remove.textContent = 'Menghapus...';

        try {
            await apiFetch(
                `/creator/media/${media.id}`,
                {
                    method: 'DELETE'
                }
            );

            showToast(
                'Konten berhasil dihapus.',
                'success'
            );

            if (editingId === media.id) {
                resetForm();
            }

            await loadCreatorMedia();

        } catch (error) {
            remove.disabled = false;

            remove.textContent = 'Hapus';

            showToast(
                error.status === 403
                    ? 'Akun ini tidak memiliki akses Creator Studio.'
                    : error.message,
                'error'
            );
        }
    });

    actions.append(edit, remove);

    row.append(cover, details, actions);

    return row;
}

// ========================================
// LOAD CREATOR MEDIA
// ========================================

async function loadCreatorMedia() {
    list.replaceChildren(
        element(
            'div',
            'loading-line',
            'Memuat konten milik Creator...'
        )
    );

    listStatus.textContent = '';

    try {
        const result = await apiFetch('/creator/media');

        const items = Array.isArray(result?.data)
            ? result.data
            : [];

        list.replaceChildren();

        if (!items.length) {
            list.append(
                element(
                    'div',
                    'empty-state',
                    'Belum ada konten. Tambahkan konten pertamamu melalui form di atas.'
                )
            );

        } else {
            items.forEach((media) => {
                list.append(buildMediaRow(media));
            });
        }

        listStatus.textContent =
            `${result.meta?.total ?? items.length} konten ditemukan.`;

    } catch (error) {
        list.replaceChildren(
            element(
                'div',
                'empty-state error-state',
                error.message
            )
        );

        if (error.status === 403) {
            showToast(
                'Akun ini tidak memiliki izin sebagai creator.',
                'error'
            );
        }
    }
}

// ========================================
// SUBMIT FORM
// CREATE DAN UPDATE
// ========================================

form?.addEventListener('submit', async (event) => {
    event.preventDefault();

    clearFieldErrors(form);

    setFormLoading(true);

    try {
        const formData = new FormData(form);

        const rawGenres = String(
            formData.get('genres') || ''
        );

        formData.delete('genres');

        rawGenres
            .split(',')
            .map((genre) => genre.trim())
            .filter(Boolean)
            .forEach((genre, index) => {
                formData.append(
                    `genres[${index}]`,
                    genre
                );
            });

        // Jika tidak ada gambar baru, jangan kirim field thumbnail.
        if (!form.elements.thumbnail.files.length) {
            formData.delete('thumbnail');
        }

        if (editingId) {
            /*
             * Method spoofing:
             * POST + _method=PATCH.
             * Digunakan agar multipart upload terbaca oleh Laravel.
             */
            formData.append('_method', 'PATCH');

            await apiFetch(
                `/creator/media/${editingId}`,
                {
                    method: 'POST',
                    body: formData
                }
            );

            showToast(
                'Perubahan konten berhasil disimpan.',
                'success'
            );

        } else {
            // CREATE MEDIA
            await apiFetch(
                '/creator/media',
                {
                    method: 'POST',
                    body: formData
                }
            );

            showToast(
                'Konten baru berhasil diterbitkan.',
                'success'
            );
        }

        resetForm();

        await loadCreatorMedia();

    } catch (error) {
        if (
            error.status === 422 &&
            error.body?.errors
        ) {
            showFieldErrors(
                form,
                error.body.errors
            );

            showToast(
                'Periksa kembali kolom yang ditandai.',
                'error'
            );

        } else if (error.status === 403) {
            showToast(
                'Akun ini tidak memiliki akses untuk mengelola konten.',
                'error'
            );

        } else {
            showToast(error.message, 'error');
        }

    } finally {
        setFormLoading(false);
    }
});

// ========================================
// CANCEL EDIT
// ========================================

cancelButton?.addEventListener('click', resetForm);

// ========================================
// ROUTE GUARD
// ========================================

const currentUser = await syncCurrentUser();

if (!localStorage.getItem('token')) {

    setFlashMessage(
        'Silakan login terlebih dahulu untuk membuka Creator Studio.'
    );

    window.location.href = 'login.html';

} else if (
    !currentUser ||
    currentUser.role !== 'creator'
) {

    setFlashMessage(
        'Creator Studio hanya dapat dibuka oleh akun dengan role creator. Silakan login menggunakan akun creator.'
    );

    window.location.href = 'login.html';

} else {

    document.querySelector('#creator-welcome').textContent =
        `Halo, ${currentUser.name}. Kelola konten FlipPlay dari sini.`;

    await loadCreatorMedia();
}