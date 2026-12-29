import { apiFetch } from './api.js';

export function showToast(message, type = 'info') {
    const toast = document.querySelector('#toast');

    if (!toast || !message) return;

    toast.textContent = message;
    toast.className = `toast is-visible ${type}`;

    window.clearTimeout(showToast.timer);

    showToast.timer = window.setTimeout(() => {
        toast.classList.remove('is-visible');
    }, 4200);
}

export function setFlashMessage(message) {
    sessionStorage.setItem('flipplay_flash', message);
}

export function showFlashMessage() {
    const message = sessionStorage.getItem('flipplay_flash');

    if (message) {
        sessionStorage.removeItem('flipplay_flash');
        showToast(message, 'info');
    }
}

export function clearFieldErrors(form) {
    form?.querySelectorAll('[data-error-for]').forEach((node) => {
        node.textContent = '';
    });

    form?.querySelectorAll('.field.is-invalid').forEach((node) => {
        node.classList.remove('is-invalid');
    });

    form?.querySelector('[data-form-error]')?.replaceChildren();
}

export function showFieldErrors(form, errors = {}) {
    clearFieldErrors(form);

    let placed = false;

    Object.entries(errors).forEach(([key, messages]) => {
        const fieldName = key.split('.')[0];

        const message = Array.isArray(messages)
            ? messages[0]
            : String(messages);

        const errorNode = form.querySelector(
            `[data-error-for="${CSS.escape(fieldName)}"]`
        );

        if (errorNode) {
            errorNode.textContent = message;

            errorNode.closest('.field')?.classList.add('is-invalid');

            placed = true;
        }
    });

    if (!placed) {
        const formError = form.querySelector('[data-form-error]');

        if (formError) {
            formError.textContent = Object.values(errors).flat().join(' ');
        }
    }
}

// ========================================
// NAVIGATION BERDASARKAN ROLE
// ========================================

export function renderNavigation() {
    const token = localStorage.getItem('token');
    const role = localStorage.getItem('userRole');
    const name = localStorage.getItem('userName');

    document.querySelectorAll('[data-auth-only]').forEach((el) => {
        el.classList.toggle('hidden', !token);
    });

    document.querySelectorAll('[data-guest-only]').forEach((el) => {
        el.classList.toggle('hidden', Boolean(token));
    });

    document.querySelectorAll('[data-creator-only]').forEach((el) => {
        el.classList.toggle('hidden', role !== 'creator');
    });

    document.querySelectorAll('[data-user-name]').forEach((el) => {
        el.textContent = name || 'Akun saya';
    });
}

// ========================================
// SINKRONISASI PROFIL DARI API
// ========================================

export async function syncCurrentUser() {
    if (!localStorage.getItem('token')) {
        renderNavigation();
        return null;
    }

    try {
        const result = await apiFetch('/auth/me');

        const user = result?.user;

        if (!user) {
            throw new Error(
                'Respons profil dari server tidak sesuai.'
            );
        }

        localStorage.setItem(
            'userRole',
            user.role || 'user'
        );

        localStorage.setItem(
            'userName',
            user.name || ''
        );

        localStorage.setItem(
            'userEmail',
            user.email || ''
        );

        localStorage.setItem(
            'userId',
            String(user.id || '')
        );

        renderNavigation();

        return user;

    } catch (error) {
        renderNavigation();

        if (error.status !== 401) {
            showToast(error.message, 'error');
        }

        return null;
    }
}

// ========================================
// LOGOUT
// ========================================

async function logout() {
    const button = document.querySelector('[data-logout]');

    if (button) {
        button.disabled = true;
    }

    try {
        if (localStorage.getItem('token')) {
            await apiFetch('/auth/logout', {
                method: 'POST'
            });
        }

    } catch (error) {
        // Token tetap dihapus di browser meskipun request logout gagal.
        if (error.status !== 401) {
            console.warn('Logout API:', error.message);
        }

    } finally {
        localStorage.removeItem('token');
        localStorage.removeItem('userRole');
        localStorage.removeItem('userName');
        localStorage.removeItem('userEmail');
        localStorage.removeItem('userId');

        setFlashMessage('Kamu sudah logout dari FlipPlay.');

        window.location.href = 'login.html';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    renderNavigation();
    showFlashMessage();

    document.querySelectorAll('[data-logout]').forEach((button) => {
        button.addEventListener('click', logout);
    });
});