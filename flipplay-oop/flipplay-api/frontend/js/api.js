const API_BASE_URL = (
    window.FLIPPLAY_CONFIG?.API_BASE_URL ||
    'http://127.0.0.1:8000/api'
).replace(/\/+$/, '');

export function getApiBaseUrl() {
    return API_BASE_URL;
}

function saveFlashMessage(message) {
    sessionStorage.setItem('flipplay_flash', message);
}

function handleExpiredSession() {
    localStorage.removeItem('token');
    localStorage.removeItem('userRole');
    localStorage.removeItem('userName');
    localStorage.removeItem('userEmail');
    localStorage.removeItem('userId');

    const currentPage = window.location.pathname.split('/').pop();

    if (
        currentPage !== 'login.html' &&
        currentPage !== 'register.html'
    ) {
        saveFlashMessage(
            'Sesi kamu telah berakhir atau token tidak valid. Silakan login kembali.'
        );

        window.location.href = 'login.html?expired=1';
    }
}

/**
 * Satu pintu untuk seluruh request API:
 * URL, JWT, response, dan error.
 */
export async function apiFetch(endpoint, options = {}) {
    const token = localStorage.getItem('token');

    const headers = new Headers(options.headers || {});

    const isFormData =
        typeof FormData !== 'undefined' &&
        options.body instanceof FormData;

    // Melampirkan JWT jika pengguna sudah login.
    if (token) {
        headers.set('Authorization', `Bearer ${token}`);
    }

    // JSON hanya untuk request yang bukan FormData.
    if (
        options.body &&
        !isFormData &&
        !headers.has('Content-Type')
    ) {
        headers.set('Content-Type', 'application/json');
    }

    headers.set('Accept', 'application/json');

    const cleanEndpoint = String(endpoint).replace(/^\/+/, '');

    let response;

    try {
        response = await fetch(
            `${API_BASE_URL}/${cleanEndpoint}`,
            {
                ...options,
                headers
            }
        );
    } catch (networkError) {
        const error = new Error(
            'Tidak dapat terhubung ke server. Pastikan Laravel berjalan dan alamat API/CORS sudah benar.'
        );

        error.cause = networkError;

        throw error;
    }

    let result = null;

    if (response.status !== 204) {
        const raw = await response.text();

        if (raw) {
            try {
                result = JSON.parse(raw);
            } catch {
                result = {
                    message: raw
                };
            }
        }
    }

    // Token tidak valid atau kedaluwarsa.
    if (response.status === 401) {
        handleExpiredSession();

        const error = new Error(
            result?.message ||
            'Sesi tidak valid. Silakan login kembali.'
        );

        error.status = 401;
        error.body = result;

        throw error;
    }

    // Menangani error lainnya.
    if (!response.ok) {
        const error = new Error(
            result?.message ||
            `Request gagal (${response.status}).`
        );

        error.status = response.status;
        error.body = result;

        throw error;
    }

    return result;
}