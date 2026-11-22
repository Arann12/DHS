<script>
window.DHSFinanceDraft = window.DHSFinanceDraft || {
    save(key, data) {
        if (!key) return;
        try {
            sessionStorage.setItem(key, JSON.stringify(data));
        } catch (e) {}
    },

    load(key) {
        if (!key) return null;
        try {
            const raw = sessionStorage.getItem(key);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    },

    clear(key) {
        if (!key) return;
        try {
            sessionStorage.removeItem(key);
        } catch (e) {}
    },

    isEmptyHtml(html) {
        if (!html) return true;
        const stripped = String(html)
            .replace(/<[^>]*>/g, '')
            .replace(/&nbsp;/gi, ' ')
            .trim();
        return stripped === '';
    },

    hasUserInput(draft, defaults) {
        if (!draft || typeof draft !== 'object') return false;
        defaults = defaults || {};
        const skipKeys = [
            'editMode', 'itemId', 'is_piutang', 'piutang_lunas_at',
            'is_pending_piutang', 'sisa_piutang', 'resetTick', 'programLabel'
        ];
        for (const key of Object.keys(draft)) {
            if (skipKeys.includes(key)) continue;
            const val = draft[key];
            const def = defaults[key];
            if (key === 'keterangan') {
                if (!this.isEmptyHtml(val) && val !== def) return true;
                continue;
            }
            if (typeof val === 'boolean') {
                if (def !== undefined && val !== def) return true;
                continue;
            }
            if (val !== undefined && val !== null && val !== '') {
                if (def !== undefined && def !== null && String(val) === String(def)) {
                    continue;
                }
                return true;
            }
        }
        return false;
    },

    async submitFormAjax(formEl) {
        const formData = new FormData(formEl);
        const res = await fetch(formEl.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        if (res.status === 401 || res.status === 419) {
            throw new Error('Sesi login Anda telah berakhir. Silakan muat ulang halaman dan login kembali.');
        }

        let data = {};
        try {
            data = await res.json();
        } catch (e) {
            if (!res.ok) {
                throw new Error('Terjadi kesalahan server (' + res.status + '). Silakan coba lagi.');
            }
        }

        if (!res.ok) {
            if (res.status === 422 && data && data.errors) {
                const msgs = Object.values(data.errors).flat().filter(Boolean);
                throw new Error(msgs.join('\n') || data.message || 'Data yang diinput belum valid.');
            }
            throw new Error((data && data.message) || 'Gagal menyimpan data. Silakan periksa kembali isian Anda.');
        }

        return data;
    },

    async refreshDomSections(selectors) {
        if (!Array.isArray(selectors) || selectors.length === 0) return;
        const res = await fetch(window.location.href, {
            headers: { 'X-Requested-With': 'fetch' }
        });
        if (!res.ok) return;
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');

        selectors.forEach(sel => {
            const currentEl = document.querySelector(sel);
            const freshEl = doc.querySelector(sel);
            if (!currentEl || !freshEl) return;

            if (currentEl.tagName === 'SELECT') {
                const prevVal = currentEl.value;
                currentEl.innerHTML = freshEl.innerHTML;
                if (prevVal && Array.from(currentEl.options).some(o => o.value === prevVal)) {
                    currentEl.value = prevVal;
                }
            } else {
                currentEl.innerHTML = freshEl.innerHTML;
            }
        });
    }
};
</script>
