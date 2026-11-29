@extends('backoffice.layouts.app')
@section('title', 'Editor About Us')
@section('page-title', 'Editor Lengkap Halaman About Us')

@section('content')
<div x-data="aboutUsCompleteData()">

    {{-- Alert Success --}}
    <div x-show="saved" x-transition style="display:none;background:#d1fae5;border:1.5px solid #6ee7b7;border-radius:12px;padding:12px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#065f46;font-weight:600;font-size:14px;">
        <span class="material-icons-round">check_circle</span> Seluruh perubahan Halaman About Us berhasil disimpan.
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

    {{-- TAB 1: HERO --}}
    <div x-show="activeTab === 'hero'">
        <div class="bo-card" style="max-width:750px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">1. Hero Banner About Us</h2>
            <div class="form-group">
                <label class="bo-label">Judul Utama H1</label>
                <input type="text" class="bo-input" x-model="hero.title">
            </div>
            <div class="form-group">
                <label class="bo-label">Sub-label / Category</label>
                <input type="text" class="bo-input" x-model="hero.subtitle">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="bo-label">Gambar Banner</label>
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:140px;height:80px;border-radius:10px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                         @click="$store.imageUpload.open(url => { hero.bgImage = url })">
                        <template x-if="hero.bgImage">
                            <img :src="hero.bgImage" style="width:100%;height:100%;object-fit:cover;">
                        </template>
                        <template x-if="!hero.bgImage">
                            <span class="material-icons-round" style="color:#aaa;font-size:28px;">add_photo_alternate</span>
                        </template>
                    </div>
                    <div>
                        <button type="button" class="btn-secondary" style="font-size:12px;padding:7px 14px;"
                                @click="$store.imageUpload.open(url => { hero.bgImage = url })">
                            <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">edit</span> Ganti Gambar
                        </button>
                        <button type="button" x-show="hero.bgImage" class="btn-danger" style="font-size:11px;padding:5px 10px;margin-top:6px;"
                                @click="hero.bgImage = ''">
                            <span class="material-icons-round" style="font-size:13px;">delete</span> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: TAGLINE / INTRO --}}
    <div x-show="activeTab === 'intro'">
        <div class="bo-card" style="max-width:800px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">2. Tagline &amp; Intro</h2>
            <div class="form-group">
                <label class="bo-label">Label Overline</label>
                <input type="text" class="bo-input" x-model="intro.label">
            </div>
            <div class="form-group">
                <label class="bo-label">Judul Tagline (H2)</label>
                <input type="text" class="bo-input" x-model="intro.headline">
            </div>
            <div class="form-group">
                <label class="bo-label">Paragraf 1</label>
                <textarea class="bo-textarea" rows="3" x-model="intro.p1"></textarea>
            </div>
            <div class="form-group">
                <label class="bo-label">Paragraf 2</label>
                <textarea class="bo-textarea" rows="3" x-model="intro.p2"></textarea>
            </div>
            <div class="form-group">
                <label class="bo-label">Teks Kutipan Samping (Quote)</label>
                <textarea class="bo-textarea" rows="2" x-model="intro.quote"></textarea>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="bo-label">Gambar Samping (kolom kanan)</label>
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:160px;height:110px;border-radius:10px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                         @click="$store.imageUpload.open(url => { intro.image = url })">
                        <template x-if="intro.image">
                            <img :src="intro.image" style="width:100%;height:100%;object-fit:cover;">
                        </template>
                        <template x-if="!intro.image">
                            <span class="material-icons-round" style="color:#aaa;font-size:28px;">add_photo_alternate</span>
                        </template>
                    </div>
                    <div>
                        <button type="button" class="btn-secondary" style="font-size:12px;padding:7px 14px;"
                                @click="$store.imageUpload.open(url => { intro.image = url })">
                            <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">edit</span> Ganti Gambar
                        </button>
                        <button type="button" x-show="intro.image" class="btn-danger" style="font-size:11px;padding:5px 10px;margin-top:6px;"
                                @click="intro.image = ''">
                            <span class="material-icons-round" style="font-size:13px;">delete</span> Hapus
                        </button>
                        <p style="font-size:11px;color:#6b7280;margin-top:6px;">Gambar tampil di kolom kanan section intro halaman About Us.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 3: VISI MISI CORE VALUES --}}
    <div x-show="activeTab === 'vision'">
        <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="bo-card">
                    <div class="form-grid-2">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label">Section Label</label>
                            <input type="text" class="bo-input" x-model="vision.sectionLabel" placeholder="Tujuan Kami">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label">Section Title</label>
                            <input type="text" class="bo-input" x-model="vision.sectionTitle" placeholder="Visi, Misi & Core Values">
                        </div>
                    </div>
                </div>
                <div class="bo-card">
                    <div class="form-group">
                        <label class="bo-label">Judul Kartu Visi</label>
                        <input type="text" class="bo-input" x-model="vision.visiLabel" placeholder="Visi">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="bo-label">Isi Visi</label>
                        <textarea class="bo-textarea" rows="3" x-model="vision.visi"></textarea>
                    </div>
                </div>
                <div class="bo-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                        <div style="flex:1;margin-right:12px;">
                            <label class="bo-label">Judul Kartu Misi</label>
                            <input type="text" class="bo-input" x-model="vision.misiLabel" placeholder="Misi">
                        </div>
                        <button type="button" class="btn-primary" style="padding:7px 12px;font-size:12px;margin-top:18px;" @click="vision.misi.push('')">
                            <span class="material-icons-round" style="font-size:16px;">add</span> Tambah Poin
                        </button>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <template x-for="(m, idx) in vision.misi" :key="idx">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <input type="text" class="bo-input" x-model="vision.misi[idx]" placeholder="Poin misi...">
                                <button type="button" class="btn-icon danger" style="width:30px;height:30px;" @click="vision.misi.splice(idx,1)">
                                    <span class="material-icons-round" style="font-size:16px;">close</span>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="bo-card">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0;">Core Values (Kartu Frosted Glass)</h2>
                    <button type="button" class="btn-primary" style="padding:6px 12px;font-size:12px;" @click="vision.coreValues.push({title:'', desc:''})">
                        <span class="material-icons-round" style="font-size:16px;">add</span> Tambah Nilai
                    </button>
                </div>
                <div class="form-group">
                    <label class="bo-label">Subjudul Deret Core Values</label>
                    <input type="text" class="bo-input" x-model="vision.coreValuesTitle" placeholder="Core Values (Nilai-Nilai Utama)">
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <template x-for="(val, idx) in vision.coreValues" :key="idx">
                        <div style="padding:12px;background:#fafafa;border-radius:10px;border:1.5px solid #eee;">
                            <div style="display:flex;gap:8px;align-items:center;margin-bottom:6px;">
                                <input type="text" class="bo-input" style="padding:6px 8px;font-weight:700;flex:1;" x-model="val.title" placeholder="Judul Nilai">
                                <button type="button" x-show="vision.coreValues.length > 1" class="btn-icon danger" style="width:28px;height:28px;" @click="vision.coreValues.splice(idx,1)">
                                    <span class="material-icons-round" style="font-size:15px;">close</span>
                                </button>
                            </div>
                            <textarea class="bo-textarea" style="min-height:52px;padding:6px 8px;" x-model="val.desc" placeholder="Deskripsi singkat nilai utama..."></textarea>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 4: TIMELINE SEJARAH & MILESTONE (STORYTELLING GAMBAR 1 -> 2 -> 3) --}}
    <div x-show="activeTab === 'timeline'">
        <div class="bo-card" style="max-width:920px;">
            <div class="form-grid-2" style="margin-bottom:14px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="bo-label">Section Label (Overline)</label>
                    <input type="text" class="bo-input" x-model="timelineSectionLabel" placeholder="Perjalanan Kami">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="bo-label">Section Title (H2)</label>
                    <input type="text" class="bo-input" x-model="timelineSectionTitle" placeholder="Sejarah & Milestone">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:22px;">
                <label class="bo-label">Deskripsi Pengantar Section</label>
                <input type="text" class="bo-input" x-model="timelineSectionSubtitle" placeholder="Jejak langkah transformasi Denpasar Hotel School dari pulau Bali menuju panggung perhotelan dan kapal pesiar dunia.">
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px;">
                <div>
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0;">Bab Cerita Sejarah &amp; Milestone (Alur Gambar 1 &rarr; 2 &rarr; 3)</h2>
                    <p style="font-size:12px;color:#64748b;margin:4px 0 0;">Garis penghubung S-Curve otomatis mengalir mulus dari Gambar 1 ke Gambar 2, ke Gambar 3, dan seterusnya.</p>
                </div>
                <button type="button" class="btn-primary" style="padding:7px 14px;font-size:12px;"
                        @click="timeline.push({year:'', phase:'Milestone Strategis', title:'', desc:'', badge:'MILESTONE', hub:'', quote:'', stat_val:'', stat_label:'', image:''})">
                    <span class="material-icons-round" style="font-size:16px;">add</span> Tambah Bab Milestone
                </button>
            </div>

            <div style="display:flex;flex-direction:column;gap:18px;">
                <template x-for="(item, idx) in timeline" :key="idx">
                    <div style="padding:18px;background:#f8fafc;border-radius:16px;border:1.5px solid #e2e8f0;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                            <span style="display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-weight:800;color:#0F2440;text-transform:uppercase;letter-spacing:0.06em;">
                                <span style="padding:2px 8px;border-radius:6px;background:rgba(197,48,48,0.12);color:#C53030;font-family:monospace;" x-text="'0' + (idx + 1)"></span>
                                <span x-text="'Bab Milestone ' + (idx + 1) + ' (' + (idx % 2 === 0 ? 'Foto Kiri' : 'Foto Kanan') + ')'"></span>
                            </span>
                            <button type="button" class="btn-icon danger" style="width:30px;height:30px;" @click="timeline.splice(idx,1)" title="Hapus Milestone">
                                <span class="material-icons-round" style="font-size:16px;">delete</span>
                            </button>
                        </div>

                        {{-- Baris 1: Tahun, Label Bab (Phase), Badge Foto --}}
                        <div class="bo-grid-3" style="display:grid;grid-template-columns:110px 1fr 185px;gap:10px;margin-bottom:10px;">
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Tahun</label>
                                <input type="text" class="bo-input" style="font-weight:700;padding:6px 10px;" x-model="item.year" placeholder="2017">
                            </div>
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Label Bab / Fase (Teks Merah Atas)</label>
                                <input type="text" class="bo-input" style="padding:6px 10px;font-size:12.5px;" x-model="item.phase" placeholder="Contoh: Kemitraan Global Bintang 5">
                            </div>
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Badge di Atas Foto</label>
                                <input type="text" class="bo-input" style="padding:6px 10px;font-size:12px;" x-model="item.badge" placeholder="GLOBAL NETWORK">
                            </div>
                        </div>

                        {{-- Baris 2: Judul Utama & Deskripsi Cerita --}}
                        <div style="margin-bottom:10px;">
                            <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Judul Utama Bab (H3)</label>
                            <input type="text" class="bo-input" style="font-weight:700;padding:7px 10px;" x-model="item.title" placeholder="Judul Milestone">
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Narasi / Deskripsi Cerita</label>
                            <textarea class="bo-textarea" style="min-height:58px;padding:8px 10px;font-size:13px;" x-model="item.desc" placeholder="Deskripsi perjalanan pada era ini..."></textarea>
                        </div>

                        {{-- Baris 3: Lokasi Hub + Kapsul Statistik (Angka & Label) --}}
                        <div class="bo-grid-3" style="display:grid;grid-template-columns:1.2fr 0.9fr 1fr;gap:10px;margin-bottom:10px;">
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Lokasi / Hub (Keterangan Foto)</label>
                                <input type="text" class="bo-input" style="padding:6px 9px;font-size:12px;" x-model="item.hub" placeholder="Contoh: Swiss & Singapura (2 Benua)">
                            </div>
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Angka Kapsul Statistik</label>
                                <input type="text" class="bo-input" style="padding:6px 9px;font-size:12px;font-weight:700;" x-model="item.stat_val" placeholder="Contoh: 5-STAR / 3.000+">
                            </div>
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Label Kapsul Statistik</label>
                                <input type="text" class="bo-input" style="padding:6px 9px;font-size:12px;" x-model="item.stat_label" placeholder="Contoh: Alumni Internasional">
                            </div>
                        </div>

                        {{-- Baris 4: Kutipan & Upload Foto --}}
                        <div class="bo-grid-auto-stack" style="display:grid;grid-template-columns:1fr auto;gap:12px;align-items:end;">
                            <div>
                                <label style="font-size:11px;font-weight:600;color:#475569;display:block;margin-bottom:3px;">Kutipan Highlight (Opsional)</label>
                                <input type="text" class="bo-input" style="padding:6px 9px;font-size:12px;" x-model="item.quote" placeholder="Kutipan singkat di bawah narasi...">
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="width:64px;height:42px;border-radius:8px;overflow:hidden;border:1.5px solid #cbd5e1;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;"
                                     @click="$store.imageUpload.open(url => { item.image = url })" title="Ganti Foto Milestone">
                                    <template x-if="item.image">
                                        <img :src="item.image" style="width:100%;height:100%;object-fit:cover;">
                                    </template>
                                    <template x-if="!item.image">
                                        <span class="material-icons-round" style="font-size:18px;color:#94a3b8;">image</span>
                                    </template>
                                </div>
                                <button type="button" class="btn-secondary" style="padding:6px 11px;font-size:11.5px;" @click="$store.imageUpload.open(url => { item.image = url })">
                                    Pilih Foto
                                </button>
                                <button type="button" x-show="item.image" class="btn-danger" style="padding:6px 8px;font-size:11px;" @click="item.image = ''" title="Reset ke foto bawaan">
                                    <span class="material-icons-round" style="font-size:14px;">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- TAB 5: PESAN DIREKTUR & KEPEMIMPINAN --}}
    <div x-show="activeTab === 'leadership'">
        <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div class="bo-card">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Kata Sambutan Direktur</h2>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="bo-label">Label Badge Atas</label>
                        <input type="text" class="bo-input" x-model="director.label" placeholder="KATA SAMBUTAN">
                    </div>
                    <div class="form-group">
                        <label class="bo-label">Judul Sambutan (H2)</label>
                        <input type="text" class="bo-input" x-model="director.title" placeholder="Pesan Direktur">
                    </div>
                </div>
                <div class="form-group">
                    <label class="bo-label">Paragraf 1</label>
                    <textarea class="bo-textarea" rows="3" x-model="director.p1"></textarea>
                </div>
                <div class="form-group">
                    <label class="bo-label">Paragraf 2</label>
                    <textarea class="bo-textarea" rows="3" x-model="director.p2"></textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="bo-label">Foto Direktur</label>
                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <div style="width:80px;height:80px;border-radius:14px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                             @click="$store.imageUpload.open(url => { director.photo = url })">
                            <template x-if="director.photo">
                                <img :src="director.photo" style="width:100%;height:100%;object-fit:cover;">
                            </template>
                            <template x-if="!director.photo">
                                <span class="material-icons-round" style="color:#aaa;font-size:24px;">person</span>
                            </template>
                        </div>
                        <div>
                            <button type="button" class="btn-secondary" style="font-size:12px;padding:6px 12px;"
                                    @click="$store.imageUpload.open(url => { director.photo = url })">
                                <span class="material-icons-round" style="font-size:15px;vertical-align:middle;">edit</span> Ganti
                            </button>
                            <button type="button" x-show="director.photo" class="btn-danger" style="font-size:11px;padding:4px 8px;margin-top:4px;"
                                    @click="director.photo = ''">
                                <span class="material-icons-round" style="font-size:13px;">delete</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bo-card" style="grid-column:1/-1;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0;">Tim Kepemimpinan</h2>
                    <button type="button" class="btn-primary" style="font-size:12px;padding:7px 14px;" @click="openAddLeader()">
                        <span class="material-icons-round" style="font-size:15px;vertical-align:middle;">add</span> Tambah Anggota
                    </button>
                </div>

                {{-- Daftar Anggota --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;" x-show="leaderTeam.length > 0">
                    <template x-for="(member, idx) in leaderTeam" :key="idx">
                        <div style="border:1px solid #e5e7eb;border-radius:12px;padding:16px;text-align:center;background:#fafafa;">
                            <div style="width:80px;height:80px;border-radius:50%;overflow:hidden;margin:0 auto 10px;background:#e5e7eb;display:flex;align-items:center;justify-content:center;">
                                <template x-if="member.photo">
                                    <img :src="member.photo" style="width:100%;height:100%;object-fit:cover;">
                                </template>
                                <template x-if="!member.photo">
                                    <span class="material-icons-round" style="color:#aaa;font-size:32px;">person</span>
                                </template>
                            </div>
                            <p style="font-weight:700;font-size:14px;color:#1f2937;margin:0 0 2px;" x-text="member.name"></p>
                            <p style="font-size:11px;color:#0F2440;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin:0 0 8px;" x-text="member.title"></p>
                            <p style="font-size:11px;color:#718096;margin:0 0 12px;line-height:1.5;" x-text="member.bio"></p>
                            <div style="display:flex;gap:6px;justify-content:center;">
                                <button type="button" class="btn-secondary" style="font-size:11px;padding:4px 10px;" @click="openEditLeader(idx)">
                                    <span class="material-icons-round" style="font-size:13px;">edit</span> Edit
                                </button>
                                <button type="button" class="btn-danger" style="font-size:11px;padding:4px 10px;" @click="deleteLeader(idx)">
                                    <span class="material-icons-round" style="font-size:13px;">delete</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
                <p style="color:#718096;font-size:13px;text-align:center;padding:20px 0;" x-show="leaderTeam.length === 0">
                    Belum ada anggota tim. Klik <strong>Tambah Anggota</strong> untuk memulai.
                </p>

                {{-- Modal Tambah/Edit Anggota --}}
                <div x-show="leaderModal.open" style="position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;padding:20px;" @click.self="leaderModal.open=false">
                    <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.2);">
                        <h3 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;" x-text="leaderModal.mode==='add' ? 'Tambah Anggota Tim' : 'Edit Anggota Tim'"></h3>

                        <div class="form-group">
                            <label class="bo-label">Nama Lengkap &amp; Gelar <span style="color:#C53030">*</span></label>
                            <input type="text" class="bo-input" x-model="leaderModal.form.name" placeholder="Contoh: I Made Dwija Suastana, S.H., M.H.">
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Jabatan</label>
                            <input type="text" class="bo-input" x-model="leaderModal.form.title" placeholder="Contoh: Direktur Denpasar Hotel School">
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Bio / Deskripsi Singkat</label>
                            <textarea class="bo-textarea" rows="3" x-model="leaderModal.form.bio" placeholder="Deskripsi singkat tentang peran dan pencapaian..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Foto Profil</label>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:72px;height:72px;border-radius:50%;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                                     @click="$store.imageUpload.open(url => { leaderModal.form.photo = url })">
                                    <template x-if="leaderModal.form.photo">
                                        <img :src="leaderModal.form.photo" style="width:100%;height:100%;object-fit:cover;">
                                    </template>
                                    <template x-if="!leaderModal.form.photo">
                                        <span class="material-icons-round" style="color:#aaa;font-size:24px;">person</span>
                                    </template>
                                </div>
                                <div>
                                    <button type="button" class="btn-secondary" style="font-size:12px;padding:6px 12px;"
                                            @click="$store.imageUpload.open(url => { leaderModal.form.photo = url })">
                                        <span class="material-icons-round" style="font-size:15px;vertical-align:middle;">upload</span> Upload Foto
                                    </button>
                                    <button type="button" x-show="leaderModal.form.photo" class="btn-danger" style="font-size:11px;padding:4px 8px;margin-top:4px;display:block;"
                                            @click="leaderModal.form.photo = ''">
                                        <span class="material-icons-round" style="font-size:13px;">delete</span> Hapus Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid #e5e7eb;">
                            <button type="button" class="btn-secondary" @click="leaderModal.open=false">Batal</button>
                            <button type="button" class="btn-primary" @click="saveLeader()">
                                <span class="material-icons-round" style="font-size:15px;vertical-align:middle;">save</span>
                                <span x-text="leaderModal.mode==='add' ? 'Tambah' : 'Simpan Perubahan'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 6: PARTNERSHIP PROGRAM --}}
    <div x-show="activeTab === 'partner'">
        <div class="bo-card" style="max-width:780px;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
                <div>
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0;">6. Section Partnership Program (About Us)</h2>
                    <p style="font-size:12px;color:#64748b;margin:4px 0 0;">Mengatur teks pengantar section kemitraan global di halaman Tentang Kami. Daftar logo mitra dikelola di menu Partner.</p>
                </div>
                <a href="/backoffice/partner" class="btn-secondary" style="font-size:12px;padding:7px 14px;">
                    <span class="material-icons-round" style="font-size:16px;">handshake</span> Kelola Logo Partner
                </a>
            </div>
            <div class="form-group">
                <label class="bo-label">Label Overline</label>
                <input type="text" class="bo-input" x-model="partner.label" placeholder="Kemitraan & Jaringan Global">
            </div>
            <div class="form-group">
                <label class="bo-label">Judul Section (H2)</label>
                <input type="text" class="bo-input" x-model="partner.title" placeholder="Partnership Program">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="bo-label">Deskripsi Kemitraan Global</label>
                <textarea class="bo-textarea" rows="4" x-model="partner.desc"></textarea>
            </div>
        </div>
    </div>

    {{-- TAB 7: BOTTOM CTA --}}
    <div x-show="activeTab === 'cta'">
        <div class="bo-card" style="max-width:700px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">7. CTA Bottom Banner</h2>
            <div class="form-group">
                <label class="bo-label">Judul Banner H2</label>
                <input type="text" class="bo-input" x-model="cta.title">
            </div>
            <div class="form-group">
                <label class="bo-label">Deskripsi Banner</label>
                <textarea class="bo-textarea" rows="3" x-model="cta.desc"></textarea>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="bo-label">Tombol 1 Teks</label>
                    <input type="text" class="bo-input" x-model="cta.btn1Text">
                </div>
                <div class="form-group">
                    <label class="bo-label">Tombol 1 URL</label>
                    <input type="text" class="bo-input" x-model="cta.btn1Url" placeholder="/akademi">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="bo-label">Tombol 2 Teks</label>
                    <input type="text" class="bo-input" x-model="cta.btn2Text">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="bo-label">Tombol 2 URL</label>
                    <input type="text" class="bo-input" x-model="cta.btn2Url" placeholder="/formulir-pendaftaran">
                </div>
            </div>
        </div>
    </div>

    {{-- Global Save --}}
    <div style="margin-top:28px;padding-top:20px;border-top:1px solid #e5e7eb;">
        <button class="btn-primary" style="padding:12px 28px;font-size:15px;" @click="saveAll()" :disabled="saving">
            <span class="material-icons-round" style="font-size:20px;" x-text="saving ? 'hourglass_empty' : 'save'"></span>
            <span x-text="saving ? 'Menyimpan...' : 'Simpan Seluruh Perubahan Halaman About Us'"></span>
        </button>
    </div>
</div>
@endsection

@php
    $decode = function($key) use ($sections) {
        if (!isset($sections[$key])) return [];
        $c = $sections[$key]->section_content;
        return is_array($c) ? $c : (json_decode($c, true) ?? []);
    };
    $heroData     = $decode('hero');
    $introData    = $decode('intro');
    $visionData   = $decode('vision');
    $timelineData = $decode('timeline');
    $directorData = $decode('director');
    $leaderData   = $decode('leader');
    $partnerData  = $decode('partner');
    $ctaData      = $decode('cta');

    $heroJson = [
        'title'    => !empty($heroData['title']) ? $heroData['title'] : 'Membangun Pemimpin Hospitality Masa Depan',
        'subtitle' => !empty($heroData['subtitle']) ? $heroData['subtitle'] : 'INSTITUSI & WARISAN',
        'bgImage'  => $heroData['bgImage'] ?? '',
    ];
    $introJson = [
        'label'    => !empty($introData['label']) ? $introData['label'] : 'TENTANG DHS',
        'headline' => !empty($introData['headline']) ? $introData['headline'] : 'Transforming Into Excellent',
        'p1'       => !empty($introData['p1']) ? $introData['p1'] : 'Denpasar Hotel School (DHS) adalah lembaga pendidikan dan pelatihan bidang perhotelan yang mengusung pendidikan luar negeri dengan mengintegrasikan lembaga pendidikan dan pelatihan dengan dunia industri.',
        'p2'       => !empty($introData['p2']) ? $introData['p2'] : 'Lembaga ini hadir untuk mengajak mahasiswa belajar sambil bekerja di Australia, Jerman dan Asia Tenggara melalui Partnership Program of DHS, dikenal dengan sebutan PP DHS.',
        'quote'    => !empty($introData['quote']) ? $introData['quote'] : '"Mengintegrasikan pendidikan perhotelan dengan dunia industri nyata untuk karir global."',
        'image'    => !empty($introData['image']) ? $introData['image'] : '/image/about_dhs.jpg',
    ];
    $defaultMisi = [
        'Melaksanakan program pendidikan inovatif sesuai kebutuhan industri.',
        'Mengembangkan sumberdaya pendidikan dan pelatihan secara profesional.',
        'Memberikan kesempatan mahasiswa untuk belajar sambil bekerja di Australia, Jerman dan Asia Tenggara.',
    ];
    $defaultCoreValues = [
        ['title' => 'Integritas (Integrity)', 'desc' => 'DHS memegang teguh visi dan misi guna membentuk insan pariwisata yang kompeten dan berdaya saing.'],
        ['title' => 'Tanggung Jawab (Responsibility)', 'desc' => 'DHS bertanggung jawab menghasilkan lulusan yang sesuai dengan kriteria dunia kerja serta tantangan di masa depan.'],
        ['title' => 'Kualitas (Quality)', 'desc' => 'DHS memberikan pelayanan dan solusi terbaik yang berfokus pada kualitas pembelajaran.'],
    ];
    $visionJson = [
        'sectionLabel'    => !empty($visionData['sectionLabel']) ? $visionData['sectionLabel'] : 'Tujuan Kami',
        'sectionTitle'    => !empty($visionData['sectionTitle']) ? $visionData['sectionTitle'] : 'Visi, Misi & Core Values',
        'visiLabel'       => !empty($visionData['visiLabel']) ? $visionData['visiLabel'] : 'Visi',
        'misiLabel'       => !empty($visionData['misiLabel']) ? $visionData['misiLabel'] : 'Misi',
        'coreValuesTitle' => !empty($visionData['coreValuesTitle']) ? $visionData['coreValuesTitle'] : 'Core Values (Nilai-Nilai Utama)',
        'visi'            => !empty($visionData['visi']) ? $visionData['visi'] : 'Mentransformasi lulusan SMA, SMK, dan sederajat menjadi tenaga profesional di bidang perhotelan dan pariwisata yang mau dan mampu bersaing di tingkat global.',
        'misi'            => (!empty($visionData['misi']) && is_array($visionData['misi'])) ? $visionData['misi'] : $defaultMisi,
        'coreValues'      => (!empty($visionData['coreValues']) && is_array($visionData['coreValues'])) ? $visionData['coreValues'] : $defaultCoreValues,
    ];

    $timelineSectionLabel    = !empty($timelineData['sectionLabel']) ? $timelineData['sectionLabel'] : 'Perjalanan Kami';
    $timelineSectionTitle    = !empty($timelineData['sectionTitle']) ? $timelineData['sectionTitle'] : 'Sejarah & Milestone';
    $timelineSectionSubtitle = !empty($timelineData['sectionSubtitle']) ? $timelineData['sectionSubtitle'] : 'Jejak langkah transformasi Denpasar Hotel School dari pulau Bali menuju panggung perhotelan dan kapal pesiar dunia.';

    $stageDefaults = [
        '2017' => [
            'year' => '2017',
            'phase' => 'Kemitraan Global Bintang 5',
            'title' => 'Kemitraan Marriott International',
            'desc' => 'Penandatanganan kemitraan strategis dengan Marriott International membuka akses penyaluran karir langsung tanpa potongan biaya agen fee ke jaringan hotel bintang 5 dunia.',
            'hub' => 'Jaringan Hotel Bintang 5 Dunia',
            'image' => '/image/hotel_lobby.jpg',
            'stat_val' => '5-STAR',
            'stat_label' => 'Mitra Marriott Group',
            'badge' => 'GLOBAL NETWORK',
            'quote' => 'Membuka akses karir eksklusif ke jaringan hotel bintang 5 global tanpa biaya agen.',
        ],
        '2022' => [
            'year' => '2022',
            'phase' => 'Program Lintas Benua',
            'title' => 'Program Internasional Swiss & Singapura',
            'desc' => 'Peluncuran program pertukaran mahasiswa dan magang berbayar lintas benua di Swiss dan Singapura, memperkuat kompetensi berstandar hospitality global.',
            'hub' => 'Swiss & Singapura (2 Benua)',
            'image' => '/image/international_program.jpg',
            'stat_val' => '2 BENUA',
            'stat_label' => 'Program Exchange & Magang',
            'badge' => 'GO INTERNATIONAL',
            'quote' => 'Pengalaman belajar dan magang kerja berbayar di pusat hospitality Eropa dan Asia.',
        ],
        '2024' => [
            'year' => '2024',
            'phase' => 'Jejak Global & Prestasi Alumni',
            'title' => '3.000+ Alumni di 20+ Negara Dunia',
            'desc' => 'Lebih dari 3.000 alumni DHS sukses berkarir di maskapai kapal pesiar mewah internasional serta jaringan hotel bintang 5 di lebih dari 20 negara.',
            'hub' => '20+ Negara & Kapal Pesiar Mewah',
            'image' => '/image/Kapal.jpg',
            'stat_val' => '3.000+',
            'stat_label' => 'Alumni Internasional',
            'badge' => 'ALUMNI DUNIA',
            'quote' => 'Bukti nyata alumni DHS dipercaya oleh maskapai kapal pesiar dan luxury resort dunia.',
        ],
    ];

    $rawTimelineItems = (!empty($timelineData['items']) && is_array($timelineData['items']))
        ? $timelineData['items']
        : array_values($stageDefaults);

    $timelineJson = [];
    foreach ($rawTimelineItems as $it) {
        $yr = (string) ($it['year'] ?? '');
        $def = $stageDefaults[$yr] ?? [];
        $timelineJson[] = [
            'year'       => $yr,
            'phase'      => !empty($it['phase']) ? $it['phase'] : ($def['phase'] ?? 'Milestone Strategis'),
            'title'      => !empty($it['title']) ? $it['title'] : ($def['title'] ?? ''),
            'desc'       => !empty($it['desc']) ? $it['desc'] : ($def['desc'] ?? ''),
            'badge'      => !empty($it['badge']) ? $it['badge'] : ($def['badge'] ?? 'MILESTONE'),
            'hub'        => !empty($it['hub']) ? $it['hub'] : ($def['hub'] ?? 'Jaringan Global DHS'),
            'stat_val'   => !empty($it['stat_val']) ? $it['stat_val'] : ($def['stat_val'] ?? $yr),
            'stat_label' => !empty($it['stat_label']) ? $it['stat_label'] : ($def['stat_label'] ?? 'Pencapaian'),
            'quote'      => isset($it['quote']) && $it['quote'] !== '' ? $it['quote'] : ($def['quote'] ?? ''),
            'image'      => !empty($it['image']) ? $it['image'] : ($def['image'] ?? '/image/hotel_lobby.jpg'),
        ];
    }

    $directorJson = [
        'label' => !empty($directorData['label']) ? $directorData['label'] : 'KATA SAMBUTAN',
        'title' => !empty($directorData['title']) ? $directorData['title'] : 'Pesan Direktur',
        'p1'    => $directorData['p1'] ?? '',
        'p2'    => $directorData['p2'] ?? '',
        'photo' => $directorData['photo'] ?? '',
    ];

    if (isset($leaderData['members']) && is_array($leaderData['members']) && count($leaderData['members']) > 0) {
        $leaderJson = $leaderData['members'];
    } elseif (!empty($leaderData['name'])) {
        $leaderJson = [[
            'name'  => $leaderData['name']  ?? '',
            'title' => $leaderData['title'] ?? '',
            'bio'   => $leaderData['bio']   ?? '',
            'photo' => $leaderData['photo'] ?? '',
        ]];
    } else {
        $leaderJson = [[
            'name'  => 'I Made Dwija Suastana, S.H., M.H.',
            'title' => 'Direktur Denpasar Hotel School',
            'bio'   => 'Memimpin Denpasar Hotel School (DHS) dengan komitmen penuh untuk mencetak SDM unggul berdaya saing global.',
            'photo' => $directorData['photo'] ?? '',
        ]];
    }

    $partnerJson = [
        'label' => !empty($partnerData['label']) ? $partnerData['label'] : 'Kemitraan & Jaringan Global',
        'title' => !empty($partnerData['title']) ? $partnerData['title'] : 'Partnership Program',
        'desc'  => !empty($partnerData['desc']) ? $partnerData['desc'] : 'DHS berkomitmen penuh untuk mengintegrasikan pendidikan vokasi dengan dunia industri global. Program ini menjamin penempatan magang internasional (OJT) berkualitas dan penyaluran kerja langsung di hotel bintang 4 & 5 serta kapal pesiar mewah tanpa potongan agen fee (Zero Agent Fee).',
    ];

    $ctaBtn2UrlInit = $ctaData['btn2Url'] ?? '/formulir-pendaftaran';
    if ($ctaBtn2UrlInit === '/cara-mendaftar') { $ctaBtn2UrlInit = '/formulir-pendaftaran'; }

    $ctaJson = [
        'title'    => !empty($ctaData['title']) ? $ctaData['title'] : 'Jadilah Bagian dari Keluarga DHS',
        'desc'     => !empty($ctaData['desc']) ? $ctaData['desc'] : 'Bergabunglah dengan ribuan alumni kami yang telah berhasil membangun karir gemilang di industri hospitality global.',
        'btn1Text' => !empty($ctaData['btn1Text']) ? $ctaData['btn1Text'] : 'Jelajahi Program',
        'btn1Url'  => !empty($ctaData['btn1Url']) ? $ctaData['btn1Url'] : '/akademi',
        'btn2Text' => !empty($ctaData['btn2Text']) ? $ctaData['btn2Text'] : 'Daftar Sekarang',
        'btn2Url'  => $ctaBtn2UrlInit,
    ];
@endphp

@push('scripts')
<script>
function aboutUsCompleteData() {
    return {
        saved: false,
        saving: false,
        activeTab: 'hero',
        tabs: [
            { id:'hero',       label:'1. Hero Banner',         icon:'wallpaper' },
            { id:'intro',      label:'2. Tagline & Intro',     icon:'auto_stories' },
            { id:'vision',     label:'3. Visi, Misi & Values', icon:'stars' },
            { id:'timeline',   label:'4. Sejarah & Milestone', icon:'timeline' },
            { id:'leadership', label:'5. Pesan & Leadership',  icon:'record_voice_over' },
            { id:'partner',    label:'6. Partnership Program', icon:'handshake' },
            { id:'cta',        label:'7. Bottom CTA',          icon:'call_to_action' },
        ],
        hero: @json($heroJson),
        intro: @json($introJson),
        vision: @json($visionJson),
        timelineSectionLabel: @json($timelineSectionLabel),
        timelineSectionTitle: @json($timelineSectionTitle),
        timelineSectionSubtitle: @json($timelineSectionSubtitle),
        timeline: @json($timelineJson),
        director: @json($directorJson),
        leaderTeam: @json($leaderJson),
        partner: @json($partnerJson),
        cta: @json($ctaJson),
        leaderModal: { open: false, mode: 'add', idx: -1, form: { name: '', title: '', bio: '', photo: '' } },
        openAddLeader() {
            this.leaderModal = { open: true, mode: 'add', idx: -1, form: { name: '', title: '', bio: '', photo: '' } };
        },
        openEditLeader(idx) {
            this.leaderModal = { open: true, mode: 'edit', idx, form: { ...this.leaderTeam[idx] } };
        },
        saveLeader() {
            if (!this.leaderModal.form.name.trim()) return alert('Nama wajib diisi.');
            if (this.leaderModal.mode === 'add') {
                this.leaderTeam.push({ ...this.leaderModal.form });
            } else {
                this.leaderTeam[this.leaderModal.idx] = { ...this.leaderModal.form };
            }
            this.leaderModal.open = false;
        },
        deleteLeader(idx) {
            if (confirm('Hapus anggota ini dari tim?')) this.leaderTeam.splice(idx, 1);
        },
        saveAll() {
            if (this.saving) return;
            this.saving = true;
            const sections = {
                hero: { title: 'Hero Banner', content: { title: this.hero.title, subtitle: this.hero.subtitle, bgImage: this.hero.bgImage } },
                intro: { title: 'Tagline & Intro', content: { label: this.intro.label, headline: this.intro.headline, p1: this.intro.p1, p2: this.intro.p2, quote: this.intro.quote, image: this.intro.image } },
                vision: {
                    title: 'Visi Misi Core Values',
                    content: {
                        sectionLabel: this.vision.sectionLabel,
                        sectionTitle: this.vision.sectionTitle,
                        visiLabel: this.vision.visiLabel,
                        misiLabel: this.vision.misiLabel,
                        coreValuesTitle: this.vision.coreValuesTitle,
                        visi: this.vision.visi,
                        misi: this.vision.misi,
                        coreValues: this.vision.coreValues
                    }
                },
                timeline: {
                    title: 'Sejarah Timeline',
                    content: {
                        sectionLabel: this.timelineSectionLabel,
                        sectionTitle: this.timelineSectionTitle,
                        sectionSubtitle: this.timelineSectionSubtitle,
                        items: this.timeline
                    }
                },
                director: { title: 'Pesan Direktur', content: { label: this.director.label, title: this.director.title, p1: this.director.p1, p2: this.director.p2, photo: this.director.photo } },
                leader: { title: 'Tim Kepemimpinan', content: { members: this.leaderTeam } },
                partner: { title: 'Partnership Program', content: { label: this.partner.label, title: this.partner.title, desc: this.partner.desc } },
                cta: { title: 'Bottom CTA', content: { title: this.cta.title, desc: this.cta.desc, btn1Text: this.cta.btn1Text, btn1Url: this.cta.btn1Url, btn2Text: this.cta.btn2Text, btn2Url: this.cta.btn2Url } }
            };
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch('/backoffice/about-us/update', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ sections })
            })
            .then(r => r.json())
            .then(data => {
                this.saving = false;
                if (data.success) { this.saved = true; setTimeout(() => this.saved = false, 3500); }
                else alert('Gagal menyimpan: ' + (data.message || ''));
            })
            .catch(err => { this.saving = false; console.error(err); alert('Terjadi kesalahan saat menyimpan.'); });
        }
    };
}
</script>
@endpush
