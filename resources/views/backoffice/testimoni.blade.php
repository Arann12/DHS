@extends('backoffice.layouts.app')
@section('title', 'Testimoni')
@section('page-title', 'Testimoni Alumni & Mitra')

@php
    $testiHeaderRec = \App\Models\HomepageSection::where('section_key', 'testimonial')->first();
    $testiHeaderRaw = $testiHeaderRec
        ? (is_array($testiHeaderRec->section_content) ? $testiHeaderRec->section_content : (json_decode($testiHeaderRec->section_content ?? '[]', true) ?? []))
        : [];
    $testiHeaderJson = [
        'label'    => $testiHeaderRaw['label'] ?? 'TESTIMONI ALUMNI & MITRA',
        'title'    => $testiHeaderRaw['title'] ?? 'Apa Kata Mereka',
        'subtitle' => $testiHeaderRaw['subtitle'] ?? 'Cerita nyata dari alumni dan mitra industri Denpasar Hotel School.',
    ];

    $testimoniList = $testimonials->map(function($t) {
        return [
            'id'         => $t->id,
            'nama'       => $t->name ?? '',
            'jabatan'    => $t->position ?? '',
            'perusahaan' => $t->company ?? '',
            'kutipan'    => $t->quote ?? '',
            'foto'       => $t->photo_url,
            'rating'     => (int) ($t->rating ?: 5),
            'featured'   => (bool) $t->is_featured,
            'active'     => (bool) $t->is_active,
        ];
    })->values();
@endphp

@section('content')
<div x-data="testimoniData()">

    {{-- Pengaturan Judul Section Testimoni di Beranda --}}
    <div class="bo-card" style="margin-bottom:20px;padding:18px 22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px;">
            <div>
                <h3 style="margin:0;font-family:'Playfair Display',serif;font-size:16.5px;color:#0F2440;">Judul Section "Apa Kata Mereka" (Beranda)</h3>
                <p style="margin:3px 0 0;font-size:12px;color:#64748b;">Mengatur label atas, judul utama, dan deskripsi pada carousel 3D Orbit Testimoni.</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <span x-show="headerSaved" x-transition style="display:none;font-size:12px;font-weight:700;color:#15803d;">✓ Tersimpan</span>
                <button type="button" class="btn-primary" style="padding:8px 16px;font-size:12.5px;" @click="saveHeader()" :disabled="savingHeader">
                    <span class="material-icons-round" style="font-size:16px;">save</span>
                    <span x-text="savingHeader ? 'Menyimpan...' : 'Simpan Judul Section'"></span>
                </button>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
            <div class="form-group" style="margin:0;">
                <label class="bo-label" style="font-size:11px;">Label Atas (Overline)</label>
                <input type="text" class="bo-input" x-model="header.label" placeholder="TESTIMONI ALUMNI & MITRA">
            </div>
            <div class="form-group" style="margin:0;">
                <label class="bo-label" style="font-size:11px;">Judul Section (H2)</label>
                <input type="text" class="bo-input" x-model="header.title" placeholder="Apa Kata Mereka">
            </div>
            <div class="form-group" style="margin:0;">
                <label class="bo-label" style="font-size:11px;">Subjudul / Deskripsi Singkat</label>
                <input type="text" class="bo-input" x-model="header.subtitle" placeholder="Cerita nyata dari alumni dan mitra industri...">
            </div>
        </div>
    </div>

    {{-- Toolbar Pencarian & Tambah --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
        <div class="bo-search">
            <span class="material-icons-round" style="font-size:18px;color:#718096;">search</span>
            <input type="text" placeholder="Cari nama, jabatan, atau perusahaan..." x-model="search">
        </div>
        <button class="btn-primary" @click="openModal('add')">
            <span class="material-icons-round" style="font-size:18px;">add</span>
            Tambah Testimoni
        </button>
    </div>

    {{-- Tabel Daftar Testimoni --}}
    <div class="bo-card" style="padding:0;overflow:hidden;">
        <div style="overflow-x:auto;">
        <table class="bo-table">
            <thead>
                <tr>
                    <th style="width:68px;">Avatar</th>
                    <th>Nama &amp; Instansi</th>
                    <th style="width:115px;">Bintang</th>
                    <th>Kutipan Testimoni</th>
                    <th style="width:105px;text-align:center;">Status</th>
                    <th style="width:115px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="item in filtered" :key="item.id">
                    <tr>
                        <td>
                            <div style="width:44px;height:44px;border-radius:50%;overflow:hidden;background:#0F2440;flex-shrink:0;">
                                <img x-show="item.foto" :src="item.foto" style="width:100%;height:100%;object-fit:cover;">
                                <div x-show="!item.foto" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#0F2440;">
                                    <span style="color:#fff;font-weight:700;font-size:13px;letter-spacing:0.04em;" x-text="getInitials(item.nama)"></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:5px;">
                                <span style="font-weight:700;color:#0F2440;" x-text="item.nama"></span>
                                <span class="material-icons-round" style="font-size:15px;color:#C53030;" title="Terverifikasi">verified</span>
                            </div>
                            <div style="font-size:12px;color:#64748b;margin-top:2px;">
                                <span x-text="item.jabatan || '-'"></span>
                                <template x-if="item.perusahaan && (!item.jabatan || !item.jabatan.toLowerCase().includes(item.perusahaan.toLowerCase()))">
                                    <span> &middot; <strong style="color:#C53030;" x-text="item.perusahaan"></strong></span>
                                </template>
                            </div>
                        </td>
                        <td>
                            <div style="display:inline-flex;gap:2px;color:#C53030;font-size:14px;line-height:1;">
                                <template x-for="s in 5" :key="s">
                                    <span :style="s <= (item.rating || 5) ? 'color:#C53030;' : 'color:#e2e8f0;'">&#9733;</span>
                                </template>
                            </div>
                        </td>
                        <td style="max-width:320px;">
                            <div style="font-family:'Playfair Display',serif;color:#334155;font-size:13px;line-height:1.55;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;" x-text="item.kutipan"></div>
                        </td>
                        <td style="text-align:center;">
                            <span class="badge"
                                  :class="item.active ? 'badge-green' : 'badge-red'"
                                  x-text="item.active ? 'Tampil' : 'Nonaktif'"></span>
                        </td>
                        <td>
                            <div style="display:flex;gap:8px;justify-content:center;">
                                <button class="btn-icon" @click="openModal('edit', item)" title="Edit">
                                    <span class="material-icons-round" style="font-size:17px;">edit</span>
                                </button>
                                <button class="btn-icon danger" @click="deleteItem(item.id)" title="Hapus">
                                    <span class="material-icons-round" style="font-size:17px;">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </template>
                <tr x-show="filtered.length === 0">
                    <td colspan="6" style="text-align:center;color:#718096;padding:40px;">Tidak ada testimoni ditemukan.</td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>

    {{-- Modal Tambah / Edit Testimoni (Sesuai Desain Card 2: Bintang Kiri Atas + Two-Tone Footer) --}}
    <div class="bo-modal-backdrop" x-show="modal.open" x-transition style="display:none;" @keydown.escape.window="modal.open=false">
        <div class="bo-modal" style="max-width:620px;width:95%;" @click.stop>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                <div>
                    <h3 style="margin:0;" x-text="modal.mode === 'add' ? 'Tambah Testimoni Baru' : 'Edit Testimoni'"></h3>
                    <div style="font-size:12px;color:#64748b;margin-top:2px;">Menyesuaikan tampilan Card 2 (Bintang pojok kiri atas &amp; footer profil)</div>
                </div>
                <button class="btn-icon" @click="modal.open=false"><span class="material-icons-round">close</span></button>
            </div>

            {{-- Baris Avatar + Nama + Jabatan + Perusahaan --}}
            <div style="display:flex;align-items:flex-start;gap:18px;margin-bottom:16px;flex-wrap:wrap;">
                <div style="text-align:center;width:88px;flex-shrink:0;">
                    <div style="width:72px;height:72px;margin:0 auto;border-radius:50%;overflow:hidden;background:#0F2440;cursor:pointer;position:relative;border:2px solid #e2e8f0;"
                         @click="$store.imageUpload.open(url => { modal.form.foto = url; modal.form.removeFoto = false; })">
                        <img x-show="modal.form.foto" :src="modal.form.foto" style="width:100%;height:100%;object-fit:cover;">
                        <div x-show="!modal.form.foto" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#0F2440;color:#fff;font-weight:700;font-size:20px;"
                             x-text="getInitials(modal.form.nama)"></div>
                        <div style="position:absolute;inset:0;background:rgba(15,36,64,0.45);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0">
                            <span class="material-icons-round" style="font-size:20px;color:#fff;">photo_camera</span>
                        </div>
                    </div>
                    <div style="font-size:10.5px;color:#64748b;margin-top:5px;line-height:1.3;">Opsional (otomatis inisial jika kosong)</div>
                    <button type="button" x-show="modal.form.foto"
                            @click="modal.form.foto = null; modal.form.removeFoto = true;"
                            style="margin-top:4px;font-size:10.5px;color:#C53030;background:none;border:none;cursor:pointer;font-weight:600;text-decoration:underline;">
                        Pakai Inisial
                    </button>
                </div>

                <div style="flex:1;min-width:240px;">
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="bo-label">Nama Lengkap <span style="color:#C53030;">*</span></label>
                        <input type="text" class="bo-input" x-model="modal.form.nama" placeholder="Contoh: Ni Luh Ayu Dewi">
                    </div>
                    <div class="form-grid-2" style="gap:10px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label">Jabatan / Angkatan</label>
                            <input type="text" class="bo-input" x-model="modal.form.jabatan" placeholder="Contoh: Alumni 2022 · Guest Relations">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label">Perusahaan / Mitra Hotel</label>
                            <input type="text" class="bo-input" x-model="modal.form.perusahaan" placeholder="Contoh: Ritz-Carlton Bali">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Baris Rating Bintang (Pojok Kiri Atas Card) + Status Tampil --}}
            <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;padding:12px 14px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
                <div>
                    <label class="bo-label" style="margin-bottom:6px;font-size:11.5px;">Rating Bintang (Pojok Kiri Atas Card)</label>
                    <div style="display:flex;align-items:center;gap:4px;">
                        <template x-for="star in 5" :key="star">
                            <button type="button"
                                    @click="modal.form.rating = star"
                                    style="background:none;border:none;cursor:pointer;font-size:22px;line-height:1;padding:0 2px;transition:transform 0.15s;"
                                    :style="star <= modal.form.rating ? 'color:#C53030;' : 'color:#cbd5e1;'"
                                    :title="star + ' Bintang'">&#9733;</button>
                        </template>
                        <span style="font-size:12px;font-weight:700;color:#0F2440;margin-left:6px;" x-text="modal.form.rating + ' / 5'"></span>
                    </div>
                </div>
                <div>
                    <label class="bo-label" style="margin-bottom:6px;font-size:11.5px;">Visibilitas di Website</label>
                    <button type="button"
                            @click="modal.form.active = !modal.form.active"
                            style="padding:7px 12px;border-radius:8px;font-size:12px;font-weight:700;border:1.5px solid;cursor:pointer;display:inline-flex;align-items:center;gap:6px;"
                            :style="modal.form.active ? 'background:#dcfce7;border-color:#86efac;color:#166534;' : 'background:#fee2e2;border-color:#fca5a5;color:#991b1b;'">
                        <span class="material-icons-round" style="font-size:16px;" x-text="modal.form.active ? 'visibility' : 'visibility_off'"></span>
                        <span x-text="modal.form.active ? 'Tampil di Beranda' : 'Disembunyikan'"></span>
                    </button>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label class="bo-label">Isi Kutipan Testimoni <span style="color:#C53030;">*</span></label>
                <textarea class="bo-textarea" rows="3" x-model="modal.form.kutipan" placeholder="Tuliskan kutipan testimoni alumni atau mitra industri..."></textarea>
            </div>

            {{-- Live Preview Card 2 --}}
            <div style="margin-bottom:18px;">
                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#64748b;margin-bottom:8px;">Pratinjau Kartu di Website</div>
                <div style="border-radius:16px;border:1px solid rgba(15,36,64,0.12);background:#fff;overflow:hidden;box-shadow:0 10px 26px -12px rgba(15,36,64,0.14);">
                    <div style="padding:16px 20px 14px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                            <div style="display:inline-flex;gap:3px;font-size:13px;line-height:1;">
                                <template x-for="s in 5" :key="s">
                                    <span :style="s <= modal.form.rating ? 'color:#C53030;' : 'color:#e2e8f0;'">&#9733;</span>
                                </template>
                            </div>
                            <span style="font-family:'Playfair Display',serif;font-size:26px;line-height:1;color:rgba(197,48,48,0.25);">&ldquo;</span>
                        </div>
                        <div style="font-family:'Playfair Display',serif;font-size:14.5px;line-height:1.65;color:#0F2440;"
                             x-text="modal.form.kutipan || 'Kutipan testimoni akan tampil di sini...'"></div>
                    </div>
                    <div style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:11px 20px;display:flex;align-items:center;gap:11px;">
                        <div style="width:34px;height:34px;border-radius:50%;overflow:hidden;background:#0F2440;color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <img x-show="modal.form.foto" :src="modal.form.foto" style="width:100%;height:100%;object-fit:cover;">
                            <span x-show="!modal.form.foto" x-text="getInitials(modal.form.nama)"></span>
                        </div>
                        <div style="min-width:0;flex:1;">
                            <div style="display:flex;align-items:center;gap:4px;">
                                <span style="font-weight:700;font-size:12.5px;color:#0F2440;" x-text="modal.form.nama || 'Nama Alumni'"></span>
                                <span class="material-icons-round" style="font-size:14px;color:#C53030;">verified</span>
                            </div>
                            <div style="font-size:11px;color:#64748b;">
                                <span x-text="modal.form.jabatan || 'Jabatan / Angkatan'"></span>
                                <template x-if="modal.form.perusahaan && (!modal.form.jabatan || !modal.form.jabatan.toLowerCase().includes(modal.form.perusahaan.toLowerCase()))">
                                    <span> &middot; <strong style="color:#C53030;" x-text="modal.form.perusahaan"></strong></span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="divider">
            <div style="display:flex;gap:12px;justify-content:flex-end;">
                <button class="btn-secondary" @click="modal.open=false">Batal</button>
                <button class="btn-primary" @click="saveItem()">
                    <span class="material-icons-round" style="font-size:18px;">save</span>
                    <span x-text="modal.mode === 'add' ? 'Tambah Testimoni' : 'Simpan Perubahan'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Confirm Delete --}}
    <div class="bo-modal-backdrop" x-show="confirmDelete.open" x-transition style="display:none;">
        <div class="bo-modal" style="max-width:400px;" @click.stop>
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:56px;height:56px;border-radius:50%;background:rgba(197,48,48,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <span class="material-icons-round" style="font-size:28px;color:#C53030;">delete_forever</span>
                </div>
                <h3 style="margin:0 0 8px;">Hapus Testimoni?</h3>
                <p style="font-size:14px;color:#718096;margin:0;">Testimoni ini akan dihapus permanen.</p>
            </div>
            <div style="display:flex;gap:12px;justify-content:center;">
                <button class="btn-secondary" @click="confirmDelete.open=false">Batal</button>
                <button class="btn-danger" @click="confirmDeleteItem()">
                    <span class="material-icons-round" style="font-size:17px;">delete</span> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function testimoniData() {
    return {
        search: '',
        header: @json($testiHeaderJson),
        savingHeader: false,
        headerSaved: false,
        items: @json($testimoniList),
        modal: { open:false, mode:'add', form:{}, editId:null },
        confirmDelete: { open:false, targetId:null },

        get filtered() {
            if (!this.search) return this.items;
            const q = this.search.toLowerCase();
            return this.items.filter(i =>
                (i.nama || '').toLowerCase().includes(q) ||
                (i.jabatan || '').toLowerCase().includes(q) ||
                (i.perusahaan || '').toLowerCase().includes(q) ||
                (i.kutipan || '').toLowerCase().includes(q)
            );
        },

        getInitials(name) {
            const parts = String(name || 'DHS').trim().split(/\s+/).filter(Boolean).slice(0, 2);
            return parts.map(w => w.charAt(0).toUpperCase()).join('') || 'D';
        },

        saveHeader() {
            if (this.savingHeader) return;
            this.savingHeader = true;
            fetch('/backoffice/beranda/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    sections: {
                        testimonial: {
                            title: 'Section Testimoni',
                            content: {
                                label: this.header.label || '',
                                title: this.header.title || '',
                                subtitle: this.header.subtitle || ''
                            }
                        }
                    }
                })
            })
            .then(r => r.json())
            .then(d => {
                this.savingHeader = false;
                if (d.success) {
                    this.headerSaved = true;
                    setTimeout(() => this.headerSaved = false, 3000);
                }
            })
            .catch(() => { this.savingHeader = false; alert('Gagal menyimpan judul section.'); });
        },

        openModal(mode, item = null) {
            this.modal.mode = mode;
            this.modal.editId = item ? item.id : null;
            this.modal.form = item
                ? { ...item, removeFoto: false }
                : { nama:'', jabatan:'', perusahaan:'', kutipan:'', foto:null, removeFoto:false, rating:5, featured:true, active:true };
            this.modal.open = true;
        },

        saveItem() {
            if (!String(this.modal.form.nama || '').trim()) return alert('Nama tidak boleh kosong.');
            if (!String(this.modal.form.kutipan || '').trim()) return alert('Isi kutipan tidak boleh kosong.');

            const fd = new FormData();
            fd.append('name',        this.modal.form.nama.trim());
            fd.append('position',    (this.modal.form.jabatan || '').trim());
            fd.append('company',     (this.modal.form.perusahaan || '').trim());
            fd.append('quote',       this.modal.form.kutipan.trim());
            fd.append('rating',      this.modal.form.rating || 5);
            fd.append('is_featured', this.modal.form.featured ? '1' : '0');
            fd.append('is_active',   this.modal.form.active ? '1' : '0');
            if (this.modal.form.removeFoto) {
                fd.append('remove_photo', '1');
            }
            fd.append('_token', '{{ csrf_token() }}');

            if (this.modal.form.foto) {
                if (this.modal.form.foto.startsWith('data:')) {
                    fd.append('photo', dataURLtoFile(this.modal.form.foto, 'foto.png'));
                } else {
                    fd.append('photo_url', this.modal.form.foto);
                }
            }

            const url = this.modal.mode === 'add'
                ? '/backoffice/testimoni/store'
                : `/backoffice/testimoni/${this.modal.editId}/update`;
            fetch(url, { method:'POST', body: fd })
                .then(r => r.ok ? location.reload() : alert('Gagal menyimpan testimoni.'));
        },

        deleteItem(id) { this.confirmDelete.targetId = id; this.confirmDelete.open = true; },
        confirmDeleteItem() {
            fetch(`/backoffice/testimoni/${this.confirmDelete.targetId}/delete`, {
                method:'POST',
                headers:{ 'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}' },
                body: JSON.stringify({ id: this.confirmDelete.targetId })
            }).then(() => {
                this.items = this.items.filter(i => i.id !== this.confirmDelete.targetId);
                this.confirmDelete.open = false;
            });
        }
    };
}
</script>
@endpush
