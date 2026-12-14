document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('qikSearchWrapper');
    const form = document.getElementById('qikSearchForm');
    const input = document.getElementById('qikSearchInput');
    const dropdown = document.getElementById('qikSearchDropdown');

    if (!wrapper || !form || !input || !dropdown) return;

    const searchUrl = input.dataset.searchUrl || '/search/quizzes';
    let debounceTimer = null;
    let activeController = null;

    const escapeHtml = (str) => {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    };

    const closeDropdown = () => {
        dropdown.hidden = true;
        dropdown.innerHTML = '';
    };

    const renderResults = (items, query) => {
        if (!items.length) {
            dropdown.innerHTML = `
                <div class="qik-search-empty">
                    Tidak ada quizz untuk "<strong>${escapeHtml(query)}</strong>"
                </div>
            `;
            dropdown.hidden = false;
            return;
        }

        const listHtml = items.map((quiz) => `
            <a href="${escapeHtml(quiz.url)}" class="qik-search-item" role="option">
                <div class="qik-search-item-title">${escapeHtml(quiz.title)}</div>
                <div class="qik-search-item-meta">
                    ${quiz.questions_count !== undefined ? `${quiz.questions_count} Soal` : ''}
                    ${quiz.creator ? ` • oleh ${escapeHtml(quiz.creator)}` : ''}
                </div>
            </a>
        `).join('');

        dropdown.innerHTML = `
            ${listHtml}
            <button type="submit" form="qikSearchForm" class="qik-search-all">
                Lihat semua hasil untuk "${escapeHtml(query)}" →
            </button>
        `;
        dropdown.hidden = false;
    };

    const fetchResults = async (query) => {
        if (activeController) activeController.abort();
        activeController = new AbortController();

        dropdown.innerHTML = `<div class="qik-search-loading">Mencari...</div>`;
        dropdown.hidden = false;

        try {
            const url = `${searchUrl}?q=${encodeURIComponent(query)}`;
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: activeController.signal,
            });

            if (!response.ok) throw new Error('Gagal memuat hasil pencarian');

            const data = await response.json();
            renderResults(data.results || [], query);
        } catch (err) {
            if (err.name !== 'AbortError') {
                closeDropdown();
            }
        }
    };

    input.addEventListener('input', () => {
        const query = input.value.trim();
        clearTimeout(debounceTimer);

        if (query.length < 2) {
            closeDropdown();
            return;
        }

        debounceTimer = setTimeout(() => fetchResults(query), 300);
    });

    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2 && dropdown.innerHTML.trim() !== '') {
            dropdown.hidden = false;
        }
    });

    document.addEventListener('click', (e) => {
        if (!wrapper.contains(e.target)) {
            closeDropdown();
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeDropdown();
            input.blur();
        }
    });
});