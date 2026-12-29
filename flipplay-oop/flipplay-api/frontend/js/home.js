import { apiFetch } from './api.js';

import {
    renderNavigation,
    showToast,
    syncCurrentUser
} from './ui.js';

const grid = document.querySelector('#media-grid');
const status = document.querySelector('#status-message');
const pagination = document.querySelector('#pagination');
const searchForm = document.querySelector('#search-form');
const typeFilter = document.querySelector('#type-filter');

const PAGE_SIZE = 8;

const TENRAI_URL =
    window.FLIPPLAY_CONFIG.TENRAI_API_BASE_URL;

let allMedia = [];
let currentDataset = [];
let visibleMedia = [];

let currentPage = 1;
let activeSearch = '';
let activeType = '';
let searchSource = 'database';

let requestNumber = 0;

// ========================================
// HELPER
// ========================================

function makeElement(tag, className, text) {
    const element = document.createElement(tag);

    if (className) element.className = className;

    if (text !== undefined) {
        element.textContent = text;
    }

    return element;
}

function normalize(value) {
    return String(value ?? '').toLowerCase().trim();
}

function showLoading(message) {
    grid.replaceChildren();

    for (let i = 0; i < PAGE_SIZE; i++) {
        grid.append(makeElement('div', 'skeleton-card'));
    }

    status.textContent = message;
    pagination.replaceChildren();
}

// ========================================
// SEARCH DATABASE LOKAL
// ========================================

function mediaMatches(media, keyword, type) {
    const matchesType =
        !type || normalize(media.type) === normalize(type);

    if (!matchesType) return false;

    const searchable = [
        media.title,
        media.creator,
        media.type_label,
        media.extra_info,
        ...(Array.isArray(media.genres) ? media.genres : [])
    ].map(normalize).join(' ');

    return searchable.includes(normalize(keyword));
}

// ========================================
// KONVERSI DATA TENRAI
// ========================================

function mapTenraiMedia(item, category, requestedType) {

    const isManga = category === 'manga';

    const rawType = normalize(item.type);

    let mediaType = 'anime';

    if (isManga) {
        mediaType =
            requestedType === 'light_novel' ||
            rawType.includes('light novel') ||
            rawType.includes('lightnovel')
                ? 'light_novel'
                : 'manga';
    }

    const images = item.images || {};

    const thumbnail =
        images.webp?.large_image_url ||
        images.webp?.image_url ||
        images.jpg?.large_image_url ||
        images.jpg?.image_url ||
        null;

    let creator = '';

    if (isManga) {
        creator = (item.authors || [])
            .map(author => author.name)
            .filter(Boolean)
            .join(', ');
    } else {
        creator = (item.studios || [])
            .map(studio => studio.name)
            .filter(Boolean)
            .join(', ');
    }

    if (!creator) {
        creator = (item.producers || [])
            .map(producer => producer.name)
            .filter(Boolean)
            .join(', ');
    }

    const year =
        item.year ||
        item.aired?.prop?.from?.year ||
        item.published?.prop?.from?.year ||
        null;

    const synopsis = item.synopsis || item.background || '';

    return {
        id: `tenrai-${item.mal_id}`,

        title: item.title_english || item.title || 'Unknown',

        type: mediaType,

        type_label:
            mediaType === 'anime'
                ? 'Anime'
                : mediaType === 'light_novel'
                    ? 'Light Novel'
                    : 'Manga',

        year: year,

        total: isManga
            ? item.volumes ?? item.chapters ?? 0
            : item.episodes ?? 0,

        genres: (item.genres || [])
            .map(genre => genre.name)
            .filter(Boolean),

        creator: creator || 'MyAnimeList Catalog',

        extra_info: synopsis
            ? synopsis.slice(0, 130) + (
                synopsis.length > 130 ? '...' : ''
            )
            : 'Informasi dari katalog anime Tenrai.',

        thumbnail_url: thumbnail,

        external_url: item.url,

        is_external: true
    };
}

// ========================================
// FETCH TENRAI API
// ========================================

async function fetchTenraiSearch(keyword, type) {

    let categories = [];

    if (type === 'anime') {
        categories = ['anime'];

    } else if (
        type === 'manga' ||
        type === 'light_novel'
    ) {
        categories = ['manga'];

    } else if (type === 'drama') {
        categories = [];

    } else {
        // Semua konten: cari anime dahulu,
        // lalu manga jika anime tidak ditemukan.
        categories = ['anime', 'manga'];
    }

    for (const category of categories) {

        const params = new URLSearchParams();

        params.set('q', keyword);

        // Filter konten aman.
        params.set('sfw-strict', 'true');

        if (category === 'manga') {

            if (type === 'manga') {
                params.set('type', 'manga');
            }

            if (type === 'light_novel') {
                params.set('type', 'lightnovel');
            }
        }

        const url =
            `${TENRAI_URL}/${category}?${params.toString()}`;

        const response = await fetch(url, {
            method: 'GET',

            headers: {
                Accept: 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(
                `Tenrai API gagal (${response.status}).`
            );
        }

        const result = await response.json();

        const items = Array.isArray(result.data)
            ? result.data
            : [];

        if (items.length > 0) {
            return items.map(item =>
                mapTenraiMedia(item, category, type)
            );
        }
    }

    return [];
}

// ========================================
// CREATE MEDIA CARD
// ========================================

function createMediaCard(media) {

    const card = makeElement('article', 'media-card');

    const cover = makeElement('div', 'media-cover');

    if (media.thumbnail_url) {

        const image = document.createElement('img');

        image.src = media.thumbnail_url;

        image.alt = `Cover ${media.title}`;

        image.loading = 'lazy';

        image.addEventListener('error', () => {
            image.remove();

            cover.append(makeElement(
                'span',
                'cover-fallback',
                media.title.slice(0, 1).toUpperCase()
            ));
        }, { once: true });

        cover.append(image);

    } else {

        cover.append(makeElement(
            'span',
            'cover-fallback',
            media.title.slice(0, 1).toUpperCase()
        ));
    }

    cover.append(makeElement(
        'span',
        'type-badge',
        media.type_label || media.type
    ));

    const content = makeElement(
        'div',
        'media-card-content'
    );

    content.append(makeElement(
        'h3',
        'media-title',
        media.title
    ));

    content.append(makeElement(
        'p',
        'media-meta',
        `${media.year || '-'} · ${media.total || 0} ${
            ['manga', 'light_novel'].includes(media.type)
                ? 'jilid'
                : 'episode'
        }`
    ));

    content.append(makeElement(
        'p',
        'media-description',
        media.extra_info || 'Konten FlipPlay'
    ));

    const genres = makeElement('div', 'genre-list');

    (media.genres || []).slice(0, 3).forEach(genre => {
        genres.append(makeElement(
            'span',
            'genre-chip',
            genre
        ));
    });

    content.append(genres);

    const footer = makeElement(
        'div',
        'media-card-footer'
    );

    footer.append(makeElement(
        'span',
        'creator-name',
        media.creator || 'FlipPlay Creator'
    ));

    // Konten eksternal tidak dimasukkan ke koleksi Laravel
    // karena belum tersimpan sebagai record database lokal.
    if (
        localStorage.getItem('token') &&
        !media.is_external
    ) {

        const saveButton = makeElement(
            'button',
            'text-button save-media',
            '＋ Koleksi'
        );

        saveButton.type = 'button';

        saveButton.addEventListener('click', async () => {

            saveButton.disabled = true;

            saveButton.textContent = 'Menyimpan...';

            try {

                await apiFetch('/collection', {
                    method: 'POST',

                    body: JSON.stringify({
                        media_id: media.id
                    })
                });

                saveButton.textContent = '✓ Tersimpan';

                showToast(
                    'Konten berhasil disimpan.',
                    'success'
                );

            } catch (error) {

                saveButton.disabled = false;

                saveButton.textContent = '＋ Koleksi';

                showToast(error.message, 'error');
            }
        });

        footer.append(saveButton);
    }

    content.append(footer);

    card.append(cover, content);

    return card;
}

// ========================================
// PAGINATION FRONTEND
// ========================================

function renderPagination() {

    pagination.replaceChildren();

    const totalPages = Math.ceil(
        currentDataset.length / PAGE_SIZE
    );

    if (totalPages <= 1) return;

    const previous = makeElement(
        'button',
        'page-button',
        '← Sebelumnya'
    );

    previous.disabled = currentPage <= 1;

    previous.addEventListener('click', () => {
        currentPage--;
        renderCurrentPage();
    });

    const label = makeElement(
        'span',
        'page-label',
        `Halaman ${currentPage} dari ${totalPages}`
    );

    const next = makeElement(
        'button',
        'page-button',
        'Berikutnya →'
    );

    next.disabled = currentPage >= totalPages;

    next.addEventListener('click', () => {
        currentPage++;
        renderCurrentPage();
    });

    pagination.append(previous, label, next);
}

// ========================================
// RENDER DATA
// ========================================

function renderCurrentPage() {

    const start = (currentPage - 1) * PAGE_SIZE;

    const pageItems = currentDataset.slice(
        start,
        start + PAGE_SIZE
    );

    visibleMedia = pageItems;

    grid.replaceChildren();

    if (pageItems.length === 0) {

        grid.append(makeElement(
            'div',
            'empty-state',
            'Tidak ada konten yang ditemukan.'
        ));

    } else {

        pageItems.forEach(media => {
            grid.append(createMediaCard(media));
        });
    }

    const sourceText =
        searchSource === 'tenrai'
            ? ' · Hasil dari Tenrai API'
            : '';

    status.textContent = activeSearch
        ? `${currentDataset.length} hasil ditemukan${sourceText}.`
        : `${allMedia.length} konten tersedia.`;

    renderPagination();
}

// ========================================
// FETCH AWAL LARAVEL
// ========================================

async function loadInitialCatalog() {

    const requestId = ++requestNumber;

    showLoading('Memuat katalog FlipPlay...');

    try {

        const result = await apiFetch('/media');

        if (requestId !== requestNumber) return;

        allMedia = Array.isArray(result?.data)
            ? result.data
            : [];

        currentDataset = allMedia;

        currentPage = 1;

        searchSource = 'database';

        renderCurrentPage();

    } catch (error) {

        if (requestId !== requestNumber) return;

        grid.replaceChildren(makeElement(
            'div',
            'empty-state error-state',
            error.message
        ));

        status.textContent = 'Gagal mengambil katalog.';

    }
}

// ========================================
// SEARCH FALLBACK
// ========================================

async function searchApiFallback(keyword, type) {

    const requestId = ++requestNumber;

    showLoading(
        'Mencari di database dan katalog eksternal...'
    );

    // 1. Cari kembali ke database Laravel.
    try {

        const params = new URLSearchParams();

        if (keyword) params.set('search', keyword);

        if (type) params.set('type', type);

        const result = await apiFetch(
            `/media?${params.toString()}`
        );

        if (requestId !== requestNumber) return;

        const databaseResults = Array.isArray(result?.data)
            ? result.data
            : [];

        if (databaseResults.length > 0) {

            currentDataset = databaseResults;

            currentPage = 1;

            searchSource = 'database';

            renderCurrentPage();

            return;
        }

    } catch (error) {

        if (error.status === 401) return;

        console.warn(
            'Database search:',
            error.message
        );
    }

    // 2. Jika tidak ada di database, cari ke Tenrai.
    try {

        const externalResults = await fetchTenraiSearch(
            keyword,
            type
        );

        if (requestId !== requestNumber) return;

        currentDataset = externalResults;

        currentPage = 1;

        searchSource = 'tenrai';

        renderCurrentPage();

        if (externalResults.length === 0) {

            status.textContent =
                'Konten tidak ditemukan di database maupun Tenrai API.';
        }

    } catch (error) {

        if (requestId !== requestNumber) return;

        grid.replaceChildren(makeElement(
            'div',
            'empty-state error-state',
            `Gagal mengakses katalog eksternal: ${error.message}`
        ));

        status.textContent =
            'Pencarian eksternal gagal.';
    }
}

// ========================================
// EXECUTE SEARCH
// ========================================

async function executeSearch() {

    const keyword = searchForm
        ?.querySelector('[name="search"]')
        ?.value.trim() || '';

    const type = typeFilter?.value || '';

    activeSearch = keyword;

    activeType = type;

    currentPage = 1;

    // Kosongkan pencarian = kembali ke database.
    if (!keyword && !type) {

        requestNumber++;

        currentDataset = allMedia;

        searchSource = 'database';

        renderCurrentPage();

        return;
    }

    // Cari di semua data lokal, bukan hanya halaman yang terlihat.
    const localResults = allMedia.filter(media =>
        mediaMatches(media, keyword, type)
    );

    if (localResults.length > 0) {

        requestNumber++;

        currentDataset = localResults;

        searchSource = 'database';

        renderCurrentPage();

        return;
    }

    // Fallback database -> Tenrai API.
    await searchApiFallback(keyword, type);
}

// ========================================
// EVENT LISTENER
// ========================================

searchForm?.addEventListener('submit', async event => {

    event.preventDefault();

    await executeSearch();
});

typeFilter?.addEventListener('change', async () => {

    await executeSearch();
});

// ========================================
// INITIALIZATION
// ========================================

await syncCurrentUser();

renderNavigation();

await loadInitialCatalog();