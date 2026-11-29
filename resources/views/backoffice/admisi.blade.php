@extends('backoffice.layouts.app')
@section('title', 'Editor Registration Form & Admisi')
@section('page-title', 'Editor Lengkap Halaman Registration Form & Admisi')

@section('content')
<div x-data="admisiCompleteData()">

    {{-- Alert Success --}}
    <div x-show="saved" x-transition style="display:none;background:#d1fae5;border:1.5px solid #6ee7b7;border-radius:12px;padding:12px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#065f46;font-weight:600;font-size:14px;">
        <span class="material-icons-round">check_circle</span> Seluruh pengaturan Halaman Registration Form &amp; Helpdesk berhasil disimpan ke database.
    </div>

    {{-- Tabs --}}
    <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:12px;margin-bottom:24px;border-bottom:1px solid #e5e7eb;scrollbar-width:none;">
        <template x-for="tab in tabs" :key="tab.id">
            <button type="button" @click="activeTab = tab.id"
                :class="activeTab === tab.id ? 'btn-primary' : 'btn-secondary'"
                style="padding:8px 14px;font-size:12.5px;white-space:nowrap;flex-shrink:0;">
                <span class="material-icons-round" style="font-size:16px;" x-text="tab.icon"></span>
                <span x-text="tab.label"></span>
            </button>
        </template>
    </div>

    {{-- TAB 1: HERO & HEADER FORM --}}
    <div x-show="activeTab === 'hero'">
        <div class="bo-card" style="max-width:900px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 6px;">1. Pengaturan Hero &amp; Header Formulir</h2>
            <p style="font-size:13px;color:#718096;margin:0 0 20px;">Sesuaikan gambar latar, judul utama halaman, serta pengantar kartu formulir pendaftaran online.</p>

            <div class="form-group">
                <label class="bo-label">Gambar Latar Hero</label>
                <div style="display:flex;align-items:flex-start;gap:14px;flex-wrap:wrap;">
                    <div style="width:180px;height:100px;border-radius:10px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                         @click="$store.imageUpload.open(url => { formSettings.hero_image = url })">
                        <template x-if="formSettings.hero_image">
                            <img :src="formSettings.hero_image" style="width:100%;height:100%;object-fit:cover;">
                        </template>
                        <template x-if="!formSettings.hero_image">
                            <span class="material-icons-round" style="color:#aaa;font-size:32px;">add_photo_alternate</span>
                        </template>
                    </div>
                    <div style="flex:1;min-width:220px;">
                        <div style="display:flex;gap:8px;margin-bottom:8px;flex-wrap:wrap;">
                            <button type="button" class="btn-secondary" style="font-size:12px;padding:7px 14px;"
                                    @click="$store.imageUpload.open(url => { formSettings.hero_image = url })">
                                <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">upload</span> Upload / Pilih Gambar
                            </button>
                            <button type="button" x-show="formSettings.hero_image" class="btn-danger"
                                    style="font-size:11px;padding:5px 10px;" @click="formSettings.hero_image = '/image/hero_registration.jpg'">
                                <span class="material-icons-round" style="font-size:13px;">restart_alt</span> Reset Default
                            </button>
                        </div>
                        <input type="text" class="bo-input" x-model="formSettings.hero_image" placeholder="/image/hero_registration.jpg" style="font-size:12px;">
                    </div>
                </div>
            </div>

            <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="bo-label">Judul Hero (H1)</label>
                    <input type="text" class="bo-input" x-model="formSettings.hero_title" placeholder="Program & Formulir Pendaftaran">
                </div>
                <div class="form-group">
                    <label class="bo-label">Subjudul Hero</label>
                    <input type="text" class="bo-input" x-model="formSettings.hero_subtitle" placeholder="Pilih Program Studi & Daftarkan Diri Anda Secara Online">
                </div>
            </div>

            <hr class="divider">

            <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="bo-label">Badge Kartu Form</label>
                    <input type="text" class="bo-input" x-model="formSettings.form_badge" placeholder="PENDAFTARAN ONLINE">
                </div>
                <div class="form-group">
                    <label class="bo-label">Teks Tombol Submit</label>
                    <input type="text" class="bo-input" x-model="formSettings.submit_text" placeholder="Kirim Pendaftaran">
                </div>
            </div>

            <div class="form-group">
                <label class="bo-label">Judul Kartu Form</label>
                <input type="text" class="bo-input" x-model="formSettings.form_title" placeholder="FORMULIR PENDAFTARAN DENPASAR HOTEL SCHOOL">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="bo-label">Deskripsi Pengantar Form</label>
                <textarea class="bo-textarea" rows="2" x-model="formSettings.form_desc" placeholder="Silakan lengkapi formulir pendaftaran di bawah ini. Tim admisi DHS akan segera menghubungi Anda."></textarea>
            </div>
        </div>
    </div>

    {{-- TAB 2: LABEL & PLACEHOLDER FIELD FORM ONLINE --}}
    <div x-show="activeTab === 'fields'">
        <div class="bo-card" style="max-width:900px;">
            <div style="margin-bottom:20px;">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 4px;">2. Label &amp; Petunjuk Field Formulir Pendaftaran</h2>
                <p style="font-size:13px;color:#718096;margin:0;">Sesuaikan judul label dan teks petunjuk (placeholder) pada setiap kolom formulir pendaftaran siswa baru.</p>
            </div>

            <div style="display:grid;gap:12px;">
                <template x-for="item in fieldMeta" :key="item.key">
                    <div style="background:#fafafa;border-radius:12px;border:1.5px solid #eee;padding:14px 16px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                            <span style="font-size:12px;font-weight:700;color:#0F2440;display:inline-flex;align-items:center;gap:6px;">
                                <span class="material-icons-round" style="font-size:16px;color:#C53030;" x-text="item.icon"></span>
                                <span x-text="item.name"></span>
                            </span>
                            <span style="font-size:11px;padding:2px 8px;border-radius:999px;font-weight:600;"
                                  :style="item.required ? 'background:#fee2e2;color:#b91c1c;' : 'background:#e2e8f0;color:#475569;'"
                                  x-text="item.required ? 'Wajib Diisi' : 'Opsional'"></span>
                        </div>
                        <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div>
                                <label class="bo-label" style="font-size:11px;">Label Tampil di Website</label>
                                <input type="text" class="bo-input" style="padding:8px 11px;" x-model="formSettings.fields[item.key].label">
                            </div>
                            <div>
                                <label class="bo-label" style="font-size:11px;" x-text="item.placeholderLabel"></label>
                                <input type="text" class="bo-input" style="padding:8px 11px;" x-model="formSettings.fields[item.key].placeholder">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- TAB 3: KONTAK ADMISI --}}
    <div x-show="activeTab === 'contact'">
        <div class="bo-card" style="max-width:700px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">3. Kontak Helpdesk Admisi</h2>
            <div class="form-group">
                <label class="bo-label">No. WhatsApp Panitia Admisi</label>
                <input type="text" class="bo-input" x-model="contact.wa">
            </div>
            <div class="form-group">
                <label class="bo-label">Email Admisi</label>
                <input type="text" class="bo-input" x-model="contact.email">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="bo-label">Jam Operasional Pelayanan</label>
                <input type="text" class="bo-input" x-model="contact.hours">
            </div>
        </div>
    </div>

    {{-- TAB 4: PREVIEW FORM --}}
    <div x-show="activeTab === 'preview'">
        <div class="bo-card" style="max-width:750px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
                <div>
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 4px;">4. Preview Form Pendaftaran</h2>
                    <p style="font-size:13px;color:#718096;margin:0;">Pratinjau langsung sesuai teks yang akan tampil di website publik.</p>
                </div>
                <a href="/formulir-pendaftaran" target="_blank" class="btn-secondary" style="padding:8px 14px;font-size:12.5px;display:flex;align-items:center;gap:6px;text-decoration:none;">
                    <span class="material-icons-round" style="font-size:16px;">open_in_new</span>
                    Buka Website Asli
                </a>
            </div>

            <div style="background:#f8f9fb;border:1.5px solid #e5e7eb;border-radius:12px;padding:24px;">
                <div style="text-align:center;margin-bottom:20px;">
                    <span style="font-size:10px;font-weight:700;letter-spacing:0.18em;color:#C53030;text-transform:uppercase;" x-text="formSettings.form_badge"></span>
                    <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:#0F2440;margin:8px 0 6px;" x-text="formSettings.form_title"></h3>
                    <p style="font-size:12px;color:#718096;" x-text="formSettings.form_desc"></p>
                </div>

                <template x-for="item in fieldMeta" :key="'prev-' + item.key">
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#222;margin-bottom:6px;">
                            <span x-text="formSettings.fields[item.key].label"></span>
                            <span x-show="item.required" style="color:#ef4444;"> *</span>
                        </label>
                        <input disabled :placeholder="formSettings.fields[item.key].placeholder" style="width:100%;border:1px solid #d1d5db;border-radius:8px;padding:9px 13px;font-size:12.5px;color:#64748b;background:#fff;box-sizing:border-box;">
                    </div>
                </template>

                <div style="margin-top:20px;display:flex;justify-content:flex-end;">
                    <button disabled style="padding:10px 22px;background:#1A365D;color:#fff;font-weight:700;font-size:12px;border:none;border-radius:8px;cursor:not-allowed;" x-text="formSettings.submit_text"></button>
                </div>
            </div>
        </div>
    </div>

    {{-- Global Save --}}
    <div style="margin-top:28px;padding-top:20px;border-top:1px solid #e5e7eb;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <button class="btn-primary" style="padding:12px 28px;font-size:15px;" @click="saveAll()">
            <span class="material-icons-round" style="font-size:20px;">save</span>
            Simpan Seluruh Pengaturan Registration Form
        </button>
        <a href="/formulir-pendaftaran" target="_blank" class="btn-secondary" style="padding:12px 20px;font-size:13px;display:flex;align-items:center;gap:6px;text-decoration:none;">
            <span class="material-icons-round" style="font-size:18px;">open_in_new</span>
            Lihat Halaman Registration di Website
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
function admisiCompleteData() {
    @php
        $rs = $regSettings ?? [];
        $rf = $rs['fields'] ?? [];
        $initialFormSettings = [
            'hero_image'    => !empty($rs['hero_image']) ? $rs['hero_image'] : '/image/hero_registration.jpg',
            'hero_title'    => !empty($rs['hero_title']) ? $rs['hero_title'] : 'Program & Formulir Pendaftaran',
            'hero_subtitle' => !empty($rs['hero_subtitle']) ? $rs['hero_subtitle'] : 'Pilih Program Studi & Daftarkan Diri Anda Secara Online',
            'form_badge'    => !empty($rs['form_badge']) ? $rs['form_badge'] : 'PENDAFTARAN ONLINE',
            'form_title'    => !empty($rs['form_title']) ? $rs['form_title'] : 'FORMULIR PENDAFTARAN DENPASAR HOTEL SCHOOL',
            'form_desc'     => !empty($rs['form_desc']) ? $rs['form_desc'] : 'Silakan lengkapi formulir pendaftaran di bawah ini. Tim admisi DHS akan segera menghubungi Anda.',
            'submit_text'   => !empty($rs['submit_text']) ? $rs['submit_text'] : 'Kirim Pendaftaran',
            'fields' => [
                'nama_lengkap' => [
                    'label'       => $rf['nama_lengkap']['label'] ?? 'Nama Lengkap',
                    'placeholder' => $rf['nama_lengkap']['placeholder'] ?? 'Masukkan nama lengkap Anda',
                ],
                'hp_wa' => [
                    'label'       => $rf['hp_wa']['label'] ?? 'HP / WA',
                    'placeholder' => $rf['hp_wa']['placeholder'] ?? '08xxxxxxxxxx (aktif di WhatsApp)',
                ],
                'email' => [
                    'label'       => $rf['email']['label'] ?? 'Email',
                    'placeholder' => $rf['email']['placeholder'] ?? 'alamat@email.com',
                ],
                'program' => [
                    'label'       => $rf['program']['label'] ?? 'Pilih Program Studi',
                    'placeholder' => $rf['program']['placeholder'] ?? '-- Pilih Program Studi --',
                ],
                'special_request' => [
                    'label'       => $rf['special_request']['label'] ?? 'Special Request',
                    'placeholder' => $rf['special_request']['placeholder'] ?? 'tuliskan hal yang Denpasar Hotel School perlu tindak lanjuti, misalnya hari, waktu dan lainnya',
                ],
                'bukti_pendaftaran' => [
                    'label'       => $rf['bukti_pendaftaran']['label'] ?? 'Unggah Bukti Biaya Pendaftaran (jika ada)',
                    'placeholder' => $rf['bukti_pendaftaran']['placeholder'] ?? 'note: size file max 2mb',
                ],
                'bukti_program' => [
                    'label'       => $rf['bukti_program']['label'] ?? 'Unggah Bukti Biaya Program (jika ada)',
                    'placeholder' => $rf['bukti_program']['placeholder'] ?? 'note: size file max 2mb',
                ],
                'sumber_info' => [
                    'label'       => $rf['sumber_info']['label'] ?? 'Informasi tentang Denpasar Hotel School diperoleh dari:',
                    'placeholder' => $rf['sumber_info']['placeholder'] ?? 'Keluarga, Teman, Media Sosial, Situs DHS, Pameran Pendidikan, dll.',
                ],
            ],
        ];
        $initialHelpdesk = [
            'wa'    => $helpdesk['helpdesk_wa'] ?? '+62 81 246 319966',
            'email' => $helpdesk['helpdesk_email'] ?? 'dhsvokasi@gmail.com',
            'hours' => $helpdesk['helpdesk_hours'] ?? 'Senin – Sabtu: 08:00 – 17:00 WITA',
        ];
    @endphp
    return {
        saved: false,
        activeTab: 'hero',
        tabs: [
            { id:'hero',     label:'1. Hero & Header',   icon:'image' },
            { id:'fields',   label:'2. Label Field Form', icon:'assignment' },
            { id:'contact',  label:'3. Kontak Helpdesk', icon:'support_agent' },
            { id:'preview',  label:'4. Preview Form',    icon:'visibility' }
        ],
        fieldMeta: [
            { key:'nama_lengkap',      name:'Kolom Nama Lengkap',           icon:'person',      required:true,  placeholderLabel:'Placeholder Input' },
            { key:'hp_wa',             name:'Kolom Nomor HP / WhatsApp',    icon:'phone',       required:true,  placeholderLabel:'Placeholder Input' },
            { key:'email',             name:'Kolom Email',                  icon:'email',       required:true,  placeholderLabel:'Placeholder Input' },
            { key:'program',           name:'Dropdown Program Studi',       icon:'school',      required:true,  placeholderLabel:'Teks Pilihan Default' },
            { key:'special_request',   name:'Kolom Special Request',        icon:'notes',       required:false, placeholderLabel:'Placeholder Textarea' },
            { key:'bukti_pendaftaran', name:'Upload Bukti Biaya Daftar',    icon:'upload_file', required:false, placeholderLabel:'Catatan Ukuran / Format' },
            { key:'bukti_program',     name:'Upload Bukti Biaya Program',   icon:'receipt_long',required:false, placeholderLabel:'Catatan Ukuran / Format' },
            { key:'sumber_info',       name:'Checkbox Sumber Informasi',    icon:'campaign',    required:false, placeholderLabel:'Keterangan (Info Internal)' }
        ],
        formSettings: @json($initialFormSettings),
        contact: @json($initialHelpdesk),
        saveAll() {
            fetch('/backoffice/admisi/update-helpdesk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    helpdesk_wa: this.contact.wa,
                    helpdesk_email: this.contact.email,
                    helpdesk_hours: this.contact.hours,
                    form_settings: this.formSettings
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.saved = true;
                    setTimeout(() => this.saved = false, 3500);
                } else {
                    alert('Gagal menyimpan pengaturan pendaftaran.');
                }
            })
            .catch(() => alert('Terjadi kesalahan koneksi saat menyimpan.'));
        }
    };
}
</script>
@endpush
