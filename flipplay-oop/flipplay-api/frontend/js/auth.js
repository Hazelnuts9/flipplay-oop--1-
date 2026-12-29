import { getApiBaseUrl } from './api.js';

import {
    clearFieldErrors,
    showFieldErrors,
    showToast
} from './ui.js';

async function readResponse(response) {
    const text = await response.text();

    if (!text) return null;

    try {
        return JSON.parse(text);
    } catch {
        return {
            message: text
        };
    }
}

function setButtonLoading(
    button,
    isLoading,
    loadingText = 'Memproses...'
) {
    if (!button) return;

    if (isLoading) {
        button.dataset.originalText = button.textContent;
        button.textContent = loadingText;
        button.disabled = true;
    } else {
        button.textContent =
            button.dataset.originalText || 'Kirim';

        button.disabled = false;
    }
}

// ========================================
// LOGIN
// ========================================

const loginForm = document.querySelector('#login-form');

if (loginForm) {
    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        clearFieldErrors(loginForm);

        const button = loginForm.querySelector(
            '[type="submit"]'
        );

        setButtonLoading(button, true, 'Sedang masuk...');

        try {
            const formData = new FormData(loginForm);

            const response = await fetch(
                `${getApiBaseUrl()}/auth/login`,
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json'
                    },

                    body: JSON.stringify({
                        email: formData.get('email'),
                        password: formData.get('password')
                    })
                }
            );

            const result = await readResponse(response);

            if (!response.ok) {
                const error = new Error(
                    result?.message ||
                    'Login gagal. Periksa kembali data akun.'
                );

                error.status = response.status;
                error.body = result;

                throw error;
            }

            if (!result?.token || !result?.user) {
                throw new Error(
                    'Server tidak mengirim token atau data pengguna.'
                );
            }

            // Simpan JWT dan informasi pengguna.
            localStorage.setItem('token', result.token);

            localStorage.setItem(
                'userRole',
                result.user.role || 'user'
            );

            localStorage.setItem(
                'userName',
                result.user.name || ''
            );

            localStorage.setItem(
                'userEmail',
                result.user.email || ''
            );

            localStorage.setItem(
                'userId',
                String(result.user.id || '')
            );

            sessionStorage.setItem(
                'flipplay_flash',
                `Selamat datang, ${result.user.name || 'pengguna'}!`
            );

            window.location.href = 'index.html';

        } catch (error) {

            if (
                error.status === 422 &&
                error.body?.errors
            ) {
                showFieldErrors(
                    loginForm,
                    error.body.errors
                );
            } else {
                showToast(error.message, 'error');
            }

        } finally {
            setButtonLoading(button, false);
        }
    });
}

// ========================================
// REGISTER
// ========================================

const registerForm = document.querySelector('#register-form');

if (registerForm) {
    registerForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        clearFieldErrors(registerForm);

        const button = registerForm.querySelector(
            '[type="submit"]'
        );

        setButtonLoading(button, true, 'Membuat akun...');

        try {
            const formData = new FormData(registerForm);

            const password = String(
                formData.get('password') || ''
            );

            const passwordConfirmation = String(
                formData.get('password_confirmation') || ''
            );

            // Pemeriksaan konfirmasi password.
            if (password !== passwordConfirmation) {
                showFieldErrors(registerForm, {
                    password_confirmation: [
                        'Konfirmasi password belum sama.'
                    ]
                });

                return;
            }

            const response = await fetch(
                `${getApiBaseUrl()}/auth/register`,
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json'
                    },

                    body: JSON.stringify({
                        name: formData.get('name'),
                        email: formData.get('email'),
                        password: password
                    })
                }
            );

            const result = await readResponse(response);

            if (!response.ok) {
                const error = new Error(
                    result?.message || 'Registrasi gagal.'
                );

                error.status = response.status;
                error.body = result;

                throw error;
            }

            sessionStorage.setItem(
                'flipplay_flash',
                'Registrasi berhasil. Silakan login dengan akun barumu.'
            );

            window.location.href = 'login.html';

        } catch (error) {

            if (
                error.status === 422 &&
                error.body?.errors
            ) {
                showFieldErrors(
                    registerForm,
                    error.body.errors
                );
            } else {
                showToast(error.message, 'error');
            }

        } finally {
            setButtonLoading(button, false);
        }
    });
}