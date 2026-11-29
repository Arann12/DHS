@extends('backoffice.layouts.app')
@section('title', 'Editor Halaman Home')
@section('page-title', 'Editor Lengkap Halaman Home / Beranda')

@section('content')
<div x-data="berandaCompleteData()">

    {{-- Alert Success --}}
    <div x-show="saved" x-transition style="display:none;background:#d1fae5;border:1.5px solid #6ee7b7;border-radius:12px;padding:12px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#065f46;font-weight:600;font-size:14px;">
        <span class="material-icons-round">check_circle</span> Seluruh perubahan Halaman Home berhasil disimpan.
    </div>

    {{-- Section Navigation Tabs --}}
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

    {{-- TAB 1: HERO SECTION --}}
    <div x-show="activeTab === 'hero'">
        <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="bo-card">
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">1. Hero Section</h2>

                    <div class="form-group">
                        <label class="bo-label">Label Atas (Overline)</label>
                        <input type="text" class="bo-input" x-model="hero.overline">
                    </div>
                    <div class="form-group">
                        <label class="bo-label">Headline Utama (H1)</label>
                        <textarea class="bo-textarea" rows="2" x-model="hero.headline"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="bo-label">Teks Petunjuk Scroll</label>
                        <input type="text" class="bo-input" x-model="hero.scrollText">
                    </div>
                </div>

                <div class="bo-card">
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">Tombol Action (CTA)</h2>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="bo-label">Teks Tombol 1</label>
                            <input type="text" class="bo-input" x-model="hero.cta1Text">
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Link Tombol 1</label>
                            <input type="text" class="bo-input" x-model="hero.cta1Link">
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Teks Tombol 2</label>
                            <input type="text" class="bo-input" x-model="hero.cta2Text">
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Link Tombol 2</label>
                            <input type="text" class="bo-input" x-model="hero.cta2Link">
                        </div>
                    </div>
                </div>

                <div class="bo-card">
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">Latar Hero</h2>

                    {{-- Media Type Toggle --}}
                    <div class="form-group">
                        <label class="bo-label">Tipe Media</label>
                        <div style="display:flex;gap:6px;">
                            <button type="button" class="btn-secondary" :class="hero.videoType === '' && 'btn-active'"
                                    @click="hero.videoType = ''; hero.videoUrl = ''">
                                <span class="material-icons-round" style="font-size:16px;">image</span> Gambar
                            </button>
                            <button type="button" class="btn-secondary" :class="hero.videoType === 'youtube' && 'btn-active'"
                                    @click="hero.videoType = 'youtube'">
                                <span class="material-icons-round" style="font-size:16px;">play_circle</span> YouTube
                            </button>
                            <button type="button" class="btn-secondary" :class="hero.videoType === 'uploaded' && 'btn-active'"
                                    @click="hero.videoType = 'uploaded'">
                                <span class="material-icons-round" style="font-size:16px;">videocam</span> Upload Video
                            </button>
                        </div>
                    </div>

                    {{-- Image Picker --}}
                    <div class="form-group" style="margin-bottom:0;" x-show="hero.videoType === ''">
                        <label class="bo-label">Gambar Latar</label>
                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div style="width:140px;height:90px;border-radius:10px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                                 @click="$store.imageUpload.open(url => { hero.image = url }, 'uploads/hero')">
                                <template x-if="hero.image">
                                    <img :src="hero.image" style="width:100%;height:100%;object-fit:cover;">
                                </template>
                                <template x-if="!hero.image">
                                    <span class="material-icons-round" style="color:#aaa;font-size:30px;">add_photo_alternate</span>
                                </template>
                            </div>
                            <div>
                                <button type="button" class="btn-secondary" style="font-size:12px;padding:7px 14px;"
                                        @click="$store.imageUpload.open(url => { hero.image = url }, 'uploads/hero')">
                                    <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">edit</span> Ganti Gambar
                                </button>
                                <button type="button" x-show="hero.image" class="btn-danger" style="font-size:11px;padding:5px 10px;margin-top:6px;"
                                        @click="hero.image = ''">
                                    <span class="material-icons-round" style="font-size:13px;">delete</span> Hapus
                                </button>
                                <div style="font-size:11px;color:#aaa;margin-top:6px;">JPG, PNG, WebP — URL atau upload</div>
                            </div>
                        </div>
                    </div>

                    {{-- YouTube Embed URL --}}
                    <div class="form-group" style="margin-bottom:0;" x-show="hero.videoType === 'youtube'">
                        <label class="bo-label">YouTube Embed URL</label>
                        <input type="text" class="bo-input" x-model="hero.videoUrl"
                               placeholder="https://www.youtube.com/embed/VIDEO_ID">
                        <div style="font-size:11px;color:#aaa;margin-top:6px;">Paste URL embed YouTube (bukan link watch)</div>
                        <template x-if="hero.videoUrl">
                            <div style="margin-top:10px;border-radius:10px;overflow:hidden;border:2px solid #d1d5db;">
                                <iframe :src="hero.videoUrl" style="width:100%;height:160px;border:0;" allowfullscreen></iframe>
                            </div>
                        </template>
                    </div>

                    {{-- Upload Video --}}
                    <div class="form-group" style="margin-bottom:0;" x-show="hero.videoType === 'uploaded'">
                        <label class="bo-label">Upload Video</label>
                        <input type="file" accept="video/mp4,video/webm" x-ref="heroVideoFile"
                               @change="uploadHeroVideo($event)" style="display:none;">
                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div style="width:140px;height:90px;border-radius:10px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                                 @click="$refs.heroVideoFile.click()">
                                <template x-if="hero.videoUrl">
                                    <video :src="hero.videoUrl" style="width:100%;height:100%;object-fit:cover;" muted></video>
                                </template>
                                <template x-if="!hero.videoUrl">
                                    <span class="material-icons-round" style="color:#aaa;font-size:30px;">videocam</span>
                                </template>
                            </div>
                            <div>
                                <button type="button" class="btn-secondary" style="font-size:12px;padding:7px 14px;"
                                        @click="$refs.heroVideoFile.click()">
                                    <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">upload</span> Pilih Video
                                </button>
                                <button type="button" x-show="hero.videoUrl" class="btn-danger" style="font-size:11px;padding:5px 10px;margin-top:6px;"
                                        @click="hero.videoUrl = ''">
                                    <span class="material-icons-round" style="font-size:13px;">delete</span> Hapus
                                </button>
                                <div style="font-size:11px;color:#aaa;margin-top:6px;">MP4, WebM — Maks 40MB. Disarankan 10-20 detik untuk looping mulus.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Preview Hero --}}
            <div class="bo-card bo-sticky-preview" style="position:sticky;top:88px;">
                <h3 style="font-family:'Playfair Display',serif;font-size:16px;color:#0F2440;margin:0 0 16px;">Preview Hero Section</h3>
                <div style="border-radius:14px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.15);background:#0F2440;color:#fff;padding:28px;text-align:center;position:relative;">
                    <div style="font-size:10px;letter-spacing:0.12em;text-transform:uppercase;opacity:0.8;margin-bottom:12px;" x-text="hero.overline"></div>
                    <div style="font-family:'Playfair Display',serif;font-size:22px;font-weight:700;line-height:1.3;margin-bottom:20px;" x-text="hero.headline"></div>
                    <div style="display:flex;gap:10px;justify-content:center;">
                        <div style="padding:10px 18px;background:#1A365D;color:#fff;border-radius:6px;font-size:11px;font-weight:700;" x-text="hero.cta1Text"></div>
                        <div style="padding:10px 18px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.4);color:#fff;border-radius:6px;font-size:11px;font-weight:700;" x-text="hero.cta2Text"></div>
                    </div>
                    <div style="font-size:10px;opacity:0.6;margin-top:20px;" x-text="hero.scrollText"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: SEKILAS DHS --}}
    <div x-show="activeTab === 'about'">
        <div class="bo-card" style="max-width:800px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">2. Section Sekilas DHS (About Intro)</h2>

            <div class="form-group">
                <label class="bo-label">Label Sekilas DHS</label>
                <input type="text" class="bo-input" x-model="about.label">
            </div>
            <div class="form-group">
                <label class="bo-label">Judul Utama (H2)</label>
                <input type="text" class="bo-input" x-model="about.headline">
            </div>
            <div class="form-group">
                <label class="bo-label">Paragraf 1</label>
                <textarea class="bo-textarea" rows="3" x-model="about.p1"></textarea>
            </div>
            <div class="form-group">
                <label class="bo-label">Paragraf 2</label>
                <textarea class="bo-textarea" rows="3" x-model="about.p2"></textarea>
            </div>
            <div class="form-group">
                <label class="bo-label">Teks Catatan Bawah</label>
                <input type="text" class="bo-input" x-model="about.note">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="bo-label">Gambar Samping</label>
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:120px;height:80px;border-radius:10px;overflow:hidden;border:2px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fafafa;"
                         @click="$store.imageUpload.open(url => { about.image = url }, 'uploads/beranda')">
                        <template x-if="about.image">
                            <img :src="about.image" style="width:100%;height:100%;object-fit:cover;">
                        </template>
                        <template x-if="!about.image">
                            <span class="material-icons-round" style="color:#aaa;font-size:28px;">add_photo_alternate</span>
                        </template>
                    </div>
                    <div>
                        <button type="button" class="btn-secondary" style="font-size:12px;padding:7px 14px;"
                                @click="$store.imageUpload.open(url => { about.image = url }, 'uploads/beranda')">
                            <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">edit</span> Ganti Gambar
                        </button>
                        <button type="button" x-show="about.image" class="btn-danger" style="font-size:11px;padding:5px 10px;margin-top:6px;"
                                @click="about.image = ''">
                            <span class="material-icons-round" style="font-size:13px;">delete</span> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="bo-card" style="max-width:800px;margin-top:20px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 8px;">Statistik</h2>
            <p style="font-size:13px;color:#718096;margin:0 0 16px;">Angka statistik yang tampil di bawah deskripsi sekilas DHS.</p>

            <div style="display:flex;flex-direction:column;gap:10px;">
                <template x-for="(stat, idx) in stats" :key="stat.id">
                    <div style="padding:12px 14px;background:#fafafa;border-radius:10px;border:1.5px solid #eee;">
                        <div class="bo-grid-stats" style="display:grid;grid-template-columns:80px 1fr 1fr auto;gap:10px;align-items:end;">
                            <div class="form-group" style="margin:0;">
                                <label class="bo-label" style="font-size:10px;">Value</label>
                                <input type="text" class="bo-input" style="padding:6px 8px;font-weight:700;font-size:15px;" x-model="stat.stat_value" placeholder="18">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label class="bo-label" style="font-size:10px;">Label</label>
                                <input type="text" class="bo-input" style="padding:6px 8px;" x-model="stat.stat_label" placeholder="YEARS OF HERITAGE">
                            </div>
                            <div class="form-group" style="margin:0;">
                                <label class="bo-label" style="font-size:10px;">Icon</label>
                                <input type="text" class="bo-input" style="padding:6px 8px;" x-model="stat.stat_icon" placeholder="school">
                            </div>
                            <div style="display:flex;gap:5px;">
                                <button class="btn-primary" style="padding:6px 10px;font-size:11px;" @click="updateStat(stat)">
                                    <span class="material-icons-round" style="font-size:14px;">save</span>
                                </button>
                                <button class="btn-icon danger" style="width:28px;height:28px;" @click="deleteStat(stat.id)">
                                    <span class="material-icons-round" style="font-size:15px;">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- TAB 3: STANDAR VISIONER --}}
    <div x-show="activeTab === 'vision'">
        <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="bo-card">
                    <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Judul Section & Visi</h2>
                    <div class="form-group">
                        <label class="bo-label">Judul Section</label>
                        <input type="text" class="bo-input" x-model="vision.sectionTitle">
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="bo-label">Label Visi</label>
                            <input type="text" class="bo-input" x-model="vision.visiLabel">
                        </div>
                        <div class="form-group">
                            <label class="bo-label">Label Misi</label>
                            <input type="text" class="bo-input" x-model="vision.misiLabel">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="bo-label">Teks Visi</label>
                        <textarea class="bo-textarea" rows="3" x-model="vision.visiText"></textarea>
                    </div>
                </div>

                <div class="bo-card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                        <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0;">Poin-poin Misi</h2>
                        <button class="btn-primary" style="padding:6px 12px;font-size:12px;" @click="vision.misiItems.push('')">
                            <span class="material-icons-round" style="font-size:16px;">add</span> Tambah Item
                        </button>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <template x-for="(m, idx) in vision.misiItems" :key="idx">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <input type="text" class="bo-input" x-model="vision.misiItems[idx]">
                                <button class="btn-icon danger" style="width:30px;height:30px;" @click="vision.misiItems.splice(idx,1)">
                                    <span class="material-icons-round" style="font-size:16px;">close</span>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="bo-card">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Core Values (4 Kartu)</h2>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <template x-for="(val, idx) in vision.coreValues" :key="idx">
                        <div style="padding:14px;background:#fafafa;border-radius:12px;border:1.5px solid #eee;">
                            <div class="bo-grid-cv" style="display:grid;grid-template-columns:120px 1fr;gap:10px;margin-bottom:8px;">
                                <input type="text" class="bo-input" style="padding:6px 8px;" x-model="val.icon" placeholder="Icon name">
                                <input type="text" class="bo-input" style="padding:6px 8px;font-weight:700;" x-model="val.title" placeholder="Judul">
                            </div>
                            <textarea class="bo-textarea" style="min-height:50px;padding:6px 8px;" x-model="val.desc" placeholder="Deskripsi"></textarea>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 4: KEHIDUPAN KAMPUS --}}
    <div x-show="activeTab === 'campus'">
        <div class="bo-card" style="max-width:900px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0;">4. Section Kehidupan & Lingkungan Kampus (6 Foto)</h2>
                <button type="button" class="btn-primary" style="font-size:12px;padding:6px 14px;" @click="campus.fotos.push({ src: '', alt: 'Foto ' + (campus.fotos.length + 1) })">
                    <span class="material-icons-round" style="font-size:16px;vertical-align:middle;">add</span> Tambah Foto
                </button>
            </div>
            <div class="form-group">
                <label class="bo-label">Judul Section</label>
                <input type="text" class="bo-input" x-model="campus.title">
            </div>
            <div class="bo-grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
                <template x-for="(foto, idx) in campus.fotos" :key="idx">
                    <div style="padding:12px;background:#fafafa;border-radius:12px;border:1.5px solid #eee;position:relative;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                            <div style="font-size:12px;font-weight:700;color:#0F2440;" x-text="'Foto ' + (idx+1)"></div>
                            <button type="button" x-show="campus.fotos.length > 3" class="btn-icon danger" style="width:22px;height:22px;" @click="campus.fotos.splice(idx, 1)" title="Hapus Slot Foto">
                                <span class="material-icons-round" style="font-size:14px;">close</span>
                            </button>
                        </div>
                        <div style="width:100%;height:80px;border-radius:8px;overflow:hidden;border:1.5px dashed #d1d5db;margin-bottom:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fff;"
                             @click="$store.imageUpload.open(url => { campus.fotos[idx].src = url }, 'uploads/beranda')">
                            <template x-if="foto.src">
                                <img :src="foto.src" style="width:100%;height:100%;object-fit:cover;">
                            </template>
                            <template x-if="!foto.src">
                                <span class="material-icons-round" style="color:#bbb;font-size:22px;">image</span>
                            </template>
                        </div>
                        <div style="display:flex;gap:6px;margin-bottom:8px;">
                            <button type="button" class="btn-secondary" style="font-size:11px;padding:4px 10px;flex:1;"
                                    @click="$store.imageUpload.open(url => { campus.fotos[idx].src = url }, 'uploads/beranda')">
                                <span class="material-icons-round" style="font-size:14px;vertical-align:middle;">edit</span> Ganti
                            </button>
                            <button type="button" x-show="foto.src" class="btn-danger" style="font-size:11px;padding:4px 8px;"
                                    @click="foto.src = ''">
                                <span class="material-icons-round" style="font-size:13px;">delete</span>
                            </button>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label" style="font-size:11px;">Alt Text</label>
                            <input type="text" class="bo-input" style="font-size:12px;padding:6px;" x-model="foto.alt">
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- TAB 5: AKADEMI UNGGULAN (3 CARDS) --}}
    <div x-show="activeTab === 'academy'">
        <div class="bo-card" style="max-width:900px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">5. Section Akademi Unggulan (3 Card Disciplines)</h2>
            <div class="form-grid-2" style="margin-bottom:20px;">
                <div class="form-group">
                    <label class="bo-label">Label Section</label>
                    <input type="text" class="bo-input" x-model="academy.label">
                </div>
                <div class="form-group">
                    <label class="bo-label">Judul Section (H2)</label>
                    <input type="text" class="bo-input" x-model="academy.headline">
                </div>
            </div>

            <div class="bo-grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
                <template x-for="(card, idx) in academy.cards" :key="idx">
                    <div style="padding:14px;background:#fafafa;border-radius:12px;border:1.5px solid #eee;">
                        <div style="font-weight:700;color:#0F2440;margin-bottom:8px;" x-text="'Card ' + (idx+1)"></div>
                        <div class="form-group">
                            <label class="bo-label" style="font-size:11px;">Judul Program</label>
                            <input type="text" class="bo-input" style="padding:6px;font-weight:600;" x-model="card.title">
                        </div>
                        <div class="form-group">
                            <label class="bo-label" style="font-size:11px;">Deskripsi Singkat</label>
                            <textarea class="bo-textarea" style="min-height:60px;padding:6px;" x-model="card.desc"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="bo-label" style="font-size:11px;">Gambar Card</label>
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <div style="width:80px;height:50px;border-radius:8px;overflow:hidden;border:1.5px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fff;"
                                     @click="$store.imageUpload.open(url => { academy.cards[idx].image = url }, 'uploads/beranda')">
                                    <template x-if="card.image">
                                        <img :src="card.image" style="width:100%;height:100%;object-fit:cover;">
                                    </template>
                                    <template x-if="!card.image">
                                        <span class="material-icons-round" style="color:#bbb;font-size:18px;">image</span>
                                    </template>
                                </div>
                                <button type="button" class="btn-secondary" style="font-size:11px;padding:4px 10px;"
                                        @click="$store.imageUpload.open(url => { academy.cards[idx].image = url }, 'uploads/beranda')">
                                    Ganti
                                </button>
                                <button type="button" x-show="card.image" class="btn-danger" style="font-size:11px;padding:4px 8px;"
                                        @click="card.image = ''">
                                    <span class="material-icons-round" style="font-size:13px;">delete</span>
                                </button>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label" style="font-size:11px;">Link Filter</label>
                            <input type="text" class="bo-input" style="padding:6px;" x-model="card.link">
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- TAB 6: FASILITAS KELAS DUNIA --}}
    <div x-show="activeTab === 'facilities'">
        <div class="bo-card" style="max-width:800px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">6. Section Fasilitas Kelas Dunia</h2>
            <div class="form-group">
                <label class="bo-label">Judul Section</label>
                <input type="text" class="bo-input" x-model="facilities.title">
            </div>

            <div class="bo-grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
                <template x-for="(fac, idx) in facilities.items" :key="idx">
                    <div style="padding:14px;background:#fafafa;border-radius:12px;border:1.5px solid #eee;">
                        <div class="form-group">
                            <label class="bo-label" style="font-size:11px;">Label Fasilitas</label>
                            <input type="text" class="bo-input" style="padding:6px;font-weight:600;" x-model="fac.label">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="bo-label" style="font-size:11px;">Gambar</label>
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <div style="width:80px;height:50px;border-radius:8px;overflow:hidden;border:1.5px dashed #d1d5db;flex-shrink:0;cursor:pointer;display:flex;align-items:center;justify-content:center;background:#fff;"
                                     @click="$store.imageUpload.open(url => { facilities.items[idx].image = url }, 'uploads/beranda')">
                                    <template x-if="fac.image">
                                        <img :src="fac.image" style="width:100%;height:100%;object-fit:cover;">
                                    </template>
                                    <template x-if="!fac.image">
                                        <span class="material-icons-round" style="color:#bbb;font-size:18px;">image</span>
                                    </template>
                                </div>
                                <button type="button" class="btn-secondary" style="font-size:11px;padding:4px 10px;"
                                        @click="$store.imageUpload.open(url => { facilities.items[idx].image = url }, 'uploads/beranda')">
                                    Ganti
                                </button>
                                <button type="button" x-show="fac.image" class="btn-danger" style="font-size:11px;padding:4px 8px;"
                                        @click="fac.image = ''">
                                    <span class="material-icons-round" style="font-size:13px;">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- TAB 7: PESAN DIREKTUR --}}
    <div x-show="activeTab === 'director'">
        <div class="bo-card" style="max-width:700px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">7. Section Pesan Direktur</h2>
            <div class="form-group">
                <label class="bo-label">Label Overline</label>
                <input type="text" class="bo-input" x-model="director.label">
            </div>
            <div class="form-group">
                <label class="bo-label">Isi Pesan / Sambutan Direktur</label>
                <textarea class="bo-textarea" rows="6" x-model="director.message"></textarea>
            </div>
            <div class="form-group">
                <label class="bo-label">Nama Lengkap & Gelar Direktur</label>
                <input type="text" class="bo-input" x-model="director.name">
            </div>
            <div class="form-group">
                <label class="bo-label">Jabatan & Subtitle</label>
                <input type="text" class="bo-input" x-model="director.title">
            </div>
        </div>
    </div>

    {{-- TAB 8: BERITA & ARTIKEL (WAWASAN) --}}
    <div x-show="activeTab === 'news'">
        <div class="bo-card" style="max-width:850px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">8. Section Berita & Artikel (Wawasan)</h2>
            <div class="form-grid-2" style="margin-bottom:20px;">
                <div class="form-group">
                    <label class="bo-label">Label Overline</label>
                    <input type="text" class="bo-input" x-model="news.label">
                </div>
                <div class="form-group">
                    <label class="bo-label">Judul Section (H2)</label>
                    <input type="text" class="bo-input" x-model="news.title">
                </div>
            </div>

            <div style="padding:16px 18px;background:#f8fafc;border-radius:12px;border:1.5px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <div>
                    <div style="font-size:13.5px;font-weight:700;color:#0F2440;">Daftar Artikel Otomatis dari Modul News</div>
                    <div style="font-size:12px;color:#64748b;margin-top:2px;">Artikel utama (Featured) dan 3 artikel terbaru di Beranda diambil otomatis dari artikel berstatus Dipublikasikan pada menu News.</div>
                </div>
                <a href="/backoffice/berita" class="btn-primary" style="font-size:12.5px;padding:8px 16px;text-decoration:none;">
                    <span class="material-icons-round" style="font-size:16px;">article</span> Kelola Artikel News
                </a>
            </div>
        </div>
    </div>

    {{-- TAB 9: PARTNERSHIP PROGRAM --}}
    <div x-show="activeTab === 'partners'">
        <div class="bo-card" style="max-width:800px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 20px;">9. Section Partnership Program</h2>
            <div class="form-group">
                <label class="bo-label">Label Overline</label>
                <input type="text" class="bo-input" x-model="partner.label">
            </div>
            <div class="form-group">
                <label class="bo-label">Judul Section (H2)</label>
                <input type="text" class="bo-input" x-model="partner.title">
            </div>
            <div class="form-group">
                <label class="bo-label">Deskripsi Kemitraan Global</label>
                <textarea class="bo-textarea" rows="4" x-model="partner.desc"></textarea>
            </div>
        </div>
    </div>

    {{-- TAB 10: KONTAK & LOKASI KAMPUS --}}
    <div x-show="activeTab === 'contact'">
        <div class="bo-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div class="bo-card" style="grid-column:1/-1;">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Judul Section Kontak &amp; Kartu Form Pertanyaan</h2>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="bo-label">Label Section Kontak</label>
                        <input type="text" class="bo-input" x-model="contact.sectionLabel" placeholder="KONTAK">
                    </div>
                    <div class="form-group">
                        <label class="bo-label">Judul Utama Kontak (H2)</label>
                        <input type="text" class="bo-input" x-model="contact.sectionTitle" placeholder="Hubungi Kami.">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="bo-label">Judul Kartu Form Pertanyaan</label>
                        <input type="text" class="bo-input" x-model="contact.formTitle" placeholder="Kirim Pertanyaan">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="bo-label">Subjudul Kartu Form Pertanyaan</label>
                        <input type="text" class="bo-input" x-model="contact.formSubtitle" placeholder="Isi formulir — pesan dikirim otomatis...">
                    </div>
                </div>
            </div>

            <div class="bo-card">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Kampus Denpasar</h2>
                <div class="form-group">
                    <label class="bo-label">Alamat Lengkap</label>
                    <textarea class="bo-textarea" rows="2" x-model="contact.denpasar.address"></textarea>
                </div>
                <div class="form-group">
                    <label class="bo-label">No. WhatsApp</label>
                    <input type="text" class="bo-input" x-model="contact.denpasar.wa">
                </div>
                <div class="form-group">
                    <label class="bo-label">Email Support</label>
                    <input type="text" class="bo-input" x-model="contact.denpasar.email">
                </div>
            </div>

            <div class="bo-card">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Kampus Klungkung</h2>
                <div class="form-group">
                    <label class="bo-label">Alamat Lengkap</label>
                    <textarea class="bo-textarea" rows="2" x-model="contact.klungkung.address"></textarea>
                </div>
                <div class="form-group">
                    <label class="bo-label">Telepon</label>
                    <input type="text" class="bo-input" x-model="contact.klungkung.phone">
                </div>
                <div class="form-group">
                    <label class="bo-label">No. WhatsApp</label>
                    <input type="text" class="bo-input" x-model="contact.klungkung.wa">
                </div>
            </div>

            <div class="bo-card" style="grid-column:1/-1;">
                <h2 style="font-family:'Playfair Display',serif;font-size:18px;color:#0F2440;margin:0 0 16px;">Link Portal & Petunjuk Arah</h2>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="bo-label">Linktree URL</label>
                        <input type="text" class="bo-input" x-model="contact.links.linktree">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="bo-label">Google Maps — URL Embed Iframe</label>
                        <input type="text" class="bo-input" x-model="contact.links.googleMaps"
                               placeholder="https://www.google.com/maps/embed?pb=..."
                               @input="mapsPreviewKey++">
                        <p style="font-size:12px;color:#718096;margin-top:6px;line-height:1.6;">
                            💡 <strong>Cara mendapatkan URL embed:</strong>
                            Buka <a href="https://maps.google.com" target="_blank" style="color:#0F2440;">Google Maps</a>
                            → cari lokasi DHS → klik ikon <strong>Share</strong> 🔗
                            → pilih tab <strong>"Embed a map"</strong>
                            → klik <strong>"COPY HTML"</strong>
                            → ambil hanya bagian <code style="background:#f3f4f6;padding:1px 4px;border-radius:3px;">src="..."</code> dari kode iframe tersebut.
                        </p>
                        {{-- Live Preview --}}
                        <div style="margin-top:12px;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;" x-show="contact.links.googleMaps">
                            <p style="font-size:11px;font-weight:600;color:#6b7280;padding:6px 10px;background:#f9fafb;margin:0;border-bottom:1px solid #e5e7eb;">PREVIEW PETA</p>
                            <template x-if="contact.links.googleMaps">
                                <iframe
                                    :src="contact.links.googleMaps"
                                    width="100%" height="300" style="border:0;display:block;"
                                    allowfullscreen loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </template>
                        </div>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="bo-label">Google Maps Directions URL <span style="font-weight:400;color:#718096;">(untuk tombol Petunjuk Arah)</span></label>
                        <input type="text" class="bo-input" x-model="contact.links.googleMapsDir"
                               placeholder="https://maps.google.com/?q=Denpasar+Hotel+School">
                        <p style="font-size:12px;color:#718096;margin-top:4px;">URL biasa dari Google Maps (bukan embed) — dipakai untuk tombol "Petunjuk Arah" yang membuka Maps di tab baru.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Save Button Global --}}
    <div style="margin-top:28px;padding-top:20px;border-top:1px solid #e5e7eb;">
        <button class="btn-primary" style="padding:12px 28px;font-size:15px;" @click="saveAll()" :disabled="saving">
            <span class="material-icons-round" style="font-size:20px;" x-text="saving ? 'hourglass_empty' : 'save'"></span>
            <span x-text="saving ? 'Menyimpan...' : 'Simpan Seluruh Perubahan Halaman Home'"></span>
        </button>
    </div>
</div>
@endsection

@php
    $statsJson = $stats->map(fn($s) => ['id' => $s->id, 'stat_key' => $s->stat_key, 'stat_value' => $s->stat_value, 'stat_label' => $s->stat_label, 'stat_icon' => $s->stat_icon ?? '', 'is_active' => (bool)$s->is_active])->values()->toArray();
    $dbSections = [];
    foreach ($sections as $key => $sec) {
        $dbSections[$key] = is_array($sec->section_content) ? $sec->section_content : json_decode($sec->section_content ?? '{}', true) ?? [];
    }
@endphp
<script>window.__DB_SECTIONS__ = @json($dbSections);</script>
@push('scripts')
<script>
function berandaCompleteData() {
    const db = window.__DB_SECTIONS__ || {};
    const h = db.hero || {}, a = db.about || {}, v = db.vision || {}, c = db.campus || {};
    const ac = db.academy || {}, f = db.facilities || {}, d = db.director || {};
    const n = db.news || {}, p = db.partner || db.partners || {}, ct = db.contact || {}, cf = db.contact_form || {};
    return {
        saved: false,
        saving: false,
        activeTab: 'hero',
        tabs: [
            { id:'hero',       label:'1. Hero Section',       icon:'wallpaper' },
            { id:'about',      label:'2. Sekilas DHS',        icon:'auto_stories' },
            { id:'vision',     label:'3. Standar Visioner',   icon:'stars' },
            { id:'campus',     label:'4. Kehidupan Kampus',   icon:'photo_library' },
            { id:'academy',    label:'5. Akademi Unggulan',   icon:'school' },
            { id:'facilities', label:'6. Fasilitas Dunia',    icon:'apartment' },
            { id:'director',   label:'7. Pesan Direktur',     icon:'record_voice_over' },
            { id:'news',       label:'8. Berita & Artikel',   icon:'article' },
            { id:'partners',   label:'9. Partnership Program',   icon:'handshake' },
            { id:'contact',    label:'10. Kontak & Lokasi',   icon:'place' },
        ],
        hero: {
            overline: h.overline || 'DENPASAR HOTEL SCHOOL — PUSAT PELATIHAN VOKASI INTERNASIONAL DI BALI',
            headline: h.headline || 'Membentuk Masa Depan Perhotelan Global',
            cta1Text: h.cta1_text || 'JELAJAHI PROGRAM',
            cta1Link: h.cta1_link || '/akademi',
            cta2Text: h.cta2_text || 'DAFTAR SEKARANG',
            cta2Link: (h.cta2_link && h.cta2_link !== '/cara-mendaftar') ? h.cta2_link : '/formulir-pendaftaran',
            scrollText: h.scroll_text || 'Geser Untuk Scroll',
            image: h.background_image || 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaJKFYExsjON0pHP43rfmOAIqTkD_R2sTlmKK5Y3CMDGPSja6oJ9DR5erhpkcJFaGwf8hwJZD58ClcpjuTPYEL5LyfjSjhB-t-AumWxxUO-avGgwTwc2wPhoyV6tw23si9SHWgb-5qyJtdTi6WaHdheSZI6A0nWVeXVQ69zkjhtBFvmGPvNvIy5vgQ3-jvlnbQ4bpVLKjjmedqgkXlfk0i_oXHtaIcsJSv5idQg1RZWqqLN8RrwIF70A',
            videoType: h.background_video_type || '',
            videoUrl: h.background_video_url || ''
        },
        about: {
            label: a.label || 'SEKILAS DHS',
            headline: a.headline || 'Transformasi Menuju Unggul.',
            p1: a.paragraph1 || 'Denpasar Hotel School (DHS) adalah lembaga pendidikan dan pelatihan bidang perhotelan yang mengusung pendidikan luar negeri dengan mengintegrasikan lembaga pendidikan dan pelatihan dengan dunia industri. DHS bernaung di bawah Yayasan Guna Widya Paramesthi.',
            p2: a.paragraph2 || 'Lembaga ini didirikan untuk memberi kesempatan generasi muda Indonesia menjadi tenaga profesional bidang perhotelan, hospitality, kapal pesiar dan pariwisata, serta belajar sambil bekerja di luar negeri.',
            note: a.note || 'Mencetak SDM pariwisata yang unggul, kompeten, dan siap bersaing di tingkat global.',
            image: a.image || 'https://lh3.googleusercontent.com/aida-public/AB6AXuA5jkBzd0EqrT-cphGIkzHYDH2a7dpxzv95e4cWzjIaFRYe8B3poCp2NncsdrneEW_ldLWrzvbO4JcdyzzGiQ-Mvb33B6kEHzU80DleUBPVkvlrCikONCi2W8yS5aMmee0S50iv_AYi1wUI-pnY1lPSKs2H7rnAXGxAPLvpZ9j5QBG9pWjHTb3FiXnNHZa6j5uJnKPdjulHepAKqk6Eb1zivof6CfMQt0IRObJoQROAn60P6jzRyfcrAQ'
        },
        vision: {
            sectionTitle: v.sectionTitle || 'Standar Visioner.',
            visiLabel: v.visiLabel || 'VISI',
            misiLabel: v.misiLabel || 'MISI',
            visiText: v.vision_text || 'Mentransformasi lulusan SMA, SMK, dan sederajat menjadi tenaga profesional di bidang perhotelan dan pariwisata yang mau dan mampu bersaing di tingkat global.',
            misiItems: v.misiItems || [
                'Melaksanakan program pendidikan inovatif sesuai kebutuhan industri.',
                'Mengembangkan sumberdaya pendidikan dan pelatihan secara profesional.',
                'Memberikan kesempatan mahasiswa untuk belajar sambil bekerja di Australia, Jerman dan Asia Tenggara.'
            ],
            coreValues: v.coreValues || [
                { icon:'verified',   title:'Integritas',     desc:'Membentuk insan pariwisata yang kompeten dan berdaya saing tinggi.' },
                { icon:'fact_check', title:'Tanggung Jawab', desc:'Menghasilkan lulusan yang sesuai kriteria dunia kerja masa depan.' },
                { icon:'star',       title:'Kualitas',        desc:'Berfokus pada penyediaan solusi dan kualitas pembelajaran terbaik.' },
                { icon:'public',     title:'Global Network',  desc:'Kesempatan kerja & belajar di Australia, Jerman & Asia Tenggara.' }
            ]
        },
        campus: {
            title: c.title || 'Kehidupan & Lingkungan Kampus',
            fotos: (() => {
                const defaults = [
                    { src: '/image/campus_students.jpg', alt: 'Praktik Mahasiswa Perhotelan' },
                    { src: '/image/culinary_students.jpg', alt: 'Praktikum Culinary Arts & Kitchen Chef' },
                    { src: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&auto=format&fit=crop', alt: 'Pelatihan Restaurant & F&B Service' },
                    { src: 'https://images.unsplash.com/photo-1574096079513-d8259312b785?w=800&auto=format&fit=crop', alt: 'Praktik Bartending & Mixology' },
                    { src: '/image/hotel_lobby.jpg', alt: 'Simulasi Perhotelan & Hospitality Suite' },
                    { src: 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&auto=format&fit=crop', alt: 'Simulasi Front Office & Pelayanan Tamu' }
                ];
                const list = (c.fotos && Array.isArray(c.fotos)) ? [...c.fotos] : [];
                while (list.length < 6) {
                    list.push(defaults[list.length] || { src: '', alt: 'Foto ' + (list.length + 1) });
                }
                return list;
            })()
        },
        academy: {
            label: ac.label || 'AKADEMI UNGGULAN',
            headline: ac.headline || 'Disiplin & Pelatihan Profesional Kami',
            cards: ac.cards || [
                { title: 'Program Internasional', desc: 'Pendidikan luar negeri berpartner dengan TAFE Australia & The Hotel School, serta Ausbildung Jerman.', image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDXptvnod1HxEn1Bx6IezKWRBCwkykUPMcRW74guW5_55XXUaalkhFqPnoliMwG70kGUvZe7BZdcexnivnWW1-lK7WedS10yZF0nB7J_ZTIXnug_xa2_b0l7ZH3uXNLTJROPIqkEBqhJapvitg8WQoVxzwTyJuSq4r3rcPwfmvU8uPENXrzHnh0AbgLiOgwmys8JVmMCyf7XQYs5X0T0iaZxtDoi7jQJeSzDcGZwmF17aEOKwCkODnBOQ', link: '/akademi?filter=internasional' },
                { title: 'Vokasi 2 Tahun', desc: 'Jurusan Culinary Arts, Perhotelan, & F&B Service dengan jaminan OJT hotel bintang 4 & 5.', image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAxW5mY_zGD0HDOuwOrmrluxFe62YYnMPXOVLSqWRlgjb2vMXfJRycIhaY-CD9oObxiUpXDfsNqINeygV8X8D-cGXIgF1TsGf1oTPgW6_TY1GU8KeHFIgeVZgBDZxo-77h1BWpzJ4Z6JQaflVOHy1jq3aT80-6ua894112IvlKWSK8uWYLygVc8fO53xwVQEVcu7Od_VANVKjmstsZjgZrBxMmHgC8V-HwKbyyG_7PWWcGVDbWh2uLnNw', link: '/akademi?filter=2-tahun' },
                { title: 'Program Eksekutif', desc: 'Program singkat 6 bulan kapal pesiar (Cook, Steward, Bartender) dengan bonus gratis paspor & seaman book.', image: '/image/Kapal.jpg', link: '/akademi?filter=eksekutif' }
            ]
        },
        facilities: {
            title: f.title || 'FASILITAS KELAS DUNIA',
            items: f.items || [
                { label: 'DAPUR INDUSTRI', image: 'https://images.unsplash.com/photo-1622021142947-da7dedc7c39a?w=800&auto=format&fit=crop' },
                { label: 'KAMAR SUITE SIMULASI', image: 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&auto=format&fit=crop' },
                { label: 'BAR PELATIHAN', image: 'https://images.unsplash.com/photo-1598994671512-395d7a6147e0?w=800&auto=format&fit=crop' }
            ]
        },
        director: {
            label: d.label || 'PESAN DIREKTUR',
            message: d.message || 'Halo sahabat excellent, Denpasar Hotel School hadir dengan sebuah komitmen untuk mengantarkan calon profesional muda menjadi SDM Indonesia yang unggul dan kompeten. Di Denpasar Hotel School, Anda akan dilatih oleh para praktisi yang telah berpengalaman di bidangnya masing-masing. Mari bergabung bersama kami, Denpasar Hotel School, kami siap mengawal Anda menjadi profesional muda yang kompeten dan memiliki daya saing global.',
            name: d.name || 'I Made Dwija Suastana, S.H., M.H.',
            title: d.title || 'DIREKTUR DENPASAR HOTEL SCHOOL — SALAM EXCELLENT!'
        },
        news: {
            label: n.label || 'WAWASAN',
            title: n.title || 'Berita & Artikel.',
            featured: n.featured || {
                category: 'KEGIATAN',
                date: '12 SEP 2024',
                title: 'Kemitraan DHS dengan Kapal Pesiar Mewah 2026',
                excerpt: 'Denpasar Hotel School mengumumkan kemitraan eksklusif dengan tiga perusahaan kapal pesiar global...'
            },
            smallArticles: n.smallArticles || [
                { category: 'LOKAKARYA', date: '25 AGU 2024', title: 'Masterclass Kuliner bersama Chef Michelin' },
                { category: 'KARIER', date: '15 AGU 2024', title: 'Lulusan Memimpin Resort Butik di Asia' },
                { category: 'KEBERLANJUTAN', date: '05 AGU 2024', title: 'Inisiatif Kampus Hospitality Berkelanjutan' }
            ]
        },
        partner: {
            label: p.label || 'Kemitraan & Jaringan Global',
            title: p.title || 'Partnership Program',
            desc: p.desc || 'DHS berkomitmen penuh untuk mengintegrasikan pendidikan vokasi dengan dunia industri global. Program ini menjamin penempatan magang internasional (OJT) berkualitas dan penyaluran kerja langsung di hotel bintang 4 & 5 serta kapal pesiar mewah tanpa potongan agen fee (Zero Agent Fee).'
        },
        contact: {
            sectionLabel: ct.section_label || 'KONTAK',
            sectionTitle: ct.section_title || 'Hubungi Kami.',
            formTitle: cf.title || 'Kirim Pertanyaan',
            formSubtitle: cf.subtitle || 'Isi formulir — pesan dikirim otomatis ke email resmi kami.',
            denpasar: {
                address: ct.denpasar_address || 'Jl. Sari Dana IV No. 1 Gatsu Barat, Denpasar 80116, Bali',
                wa: ct.denpasar_wa || '+62 81 246 319966',
                email: ct.denpasar_email || 'dhsvokasi@gmail.com'
            },
            klungkung: {
                address: ct.klungkung_address || 'Jl. Raya Takmung No. 36, Klungkung 80752, Bali',
                phone: ct.klungkung_phone || '+0366 5582998',
                wa: ct.klungkung_wa || '+62 81 337 106480'
            },
            links: {
                linktree: ct.linktree || 'https://linktr.ee/BiayaPendidikan_DHS',
                googleMaps: ct.google_maps || '',
                googleMapsDir: ct.google_maps_dir || 'https://maps.google.com/?q=Denpasar+Hotel+School',
            }
        },
        stats: @json($statsJson),
        updateStat(stat) {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch(`/backoffice/statistik/${stat.id}/update`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ stat_value: stat.stat_value, stat_label: stat.stat_label, stat_icon: stat.stat_icon, is_active: stat.is_active ? 1 : 0 })
            }).then(r => r.json()).then(data => {
                if (data.success) { this.saved = true; setTimeout(() => this.saved = false, 2500); }
            });
        },
        deleteStat(id) {
            if (!confirm('Hapus statistik ini?')) return;
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch(`/backoffice/statistik/${id}/delete`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ id })
            }).then(r => r.json()).then(data => {
                if (data.success) { this.saved = true; setTimeout(() => location.reload(), 800); }
            }).catch(() => alert('Gagal menghapus.'));
        },
        uploadHeroVideo(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (file.size > 40 * 1024 * 1024) { alert('Maks 40MB.'); return; }
            const fd = new FormData();
            fd.append('file', file);
            fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            this.saving = true;
            fetch('/backoffice/upload/video', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    this.saving = false;
                    if (data.url) {
                        this.hero.videoUrl = data.url;
                        // Refresh CSRF token after upload
                        fetch('/backoffice/beranda', { credentials: 'same-origin' })
                            .then(r => r.text())
                            .then(html => {
                                const match = html.match(/name="csrf-token"\s+content="([^"]+)"/);
                                if (match) document.querySelector('meta[name="csrf-token"]').content = match[1];
                            });
                    } else {
                        alert('Gagal upload video.');
                    }
                })
                .catch(() => { this.saving = false; alert('Gagal upload video.'); });
        },
        saveAll() {
            if (this.saving) return;
            this.saving = true;
            // Refresh CSRF token first
            fetch('/backoffice/beranda', { credentials: 'same-origin' })
                .then(r => r.text())
                .then(html => {
                    const match = html.match(/name="csrf-token"\s+content="([^"]+)"/);
                    if (match) document.querySelector('meta[name="csrf-token"]').content = match[1];
                })
                .catch(() => {})
                .finally(() => this._doSave());
        },
        _doSave() {
            const sections = {
                hero: {
                    title: 'Hero Section',
                    content: {
                        overline: this.hero.overline,
                        headline: this.hero.headline,
                        cta1_text: this.hero.cta1Text,
                        cta1_link: this.hero.cta1Link,
                        cta2_text: this.hero.cta2Text,
                        cta2_link: this.hero.cta2Link,
                        scroll_text: this.hero.scrollText,
                        background_image: this.hero.image,
                        background_video_type: this.hero.videoType,
                        background_video_url: this.hero.videoUrl
                    }
                },
                about: {
                    title: 'Sekilas DHS',
                    content: {
                        label: this.about.label,
                        headline: this.about.headline,
                        paragraph1: this.about.p1,
                        paragraph2: this.about.p2,
                        note: this.about.note,
                        image: this.about.image
                    }
                },
                vision: {
                    title: 'Visi & Misi',
                    content: {
                        sectionTitle: this.vision.sectionTitle,
                        visiLabel: this.vision.visiLabel,
                        vision_text: this.vision.visiText,
                        misiLabel: this.vision.misiLabel || 'MISI',
                        misiItems: this.vision.misiItems,
                        coreValues: this.vision.coreValues
                    }
                },
                campus: {
                    title: 'Kehidupan Kampus',
                    content: { title: this.campus.title, fotos: this.campus.fotos }
                },
                academy: {
                    title: 'Akademi Unggulan',
                    content: { label: this.academy.label, headline: this.academy.headline, cards: this.academy.cards }
                },
                facilities: {
                    title: 'Fasilitas Kelas Dunia',
                    content: { title: this.facilities.title, items: this.facilities.items }
                },
                director: {
                    title: 'Pesan Direktur',
                    content: { label: this.director.label, message: this.director.message, name: this.director.name, title: this.director.title }
                },
                news: {
                    title: 'Berita & Artikel',
                    content: { label: this.news.label, title: this.news.title, featured: this.news.featured, smallArticles: this.news.smallArticles }
                },
                partner: {
                    title: 'Partnership Program',
                    content: { label: this.partner.label, title: this.partner.title, desc: this.partner.desc }
                },
                contact: {
                    title: 'Kontak & Lokasi',
                    content: {
                        section_label: this.contact.sectionLabel,
                        section_title: this.contact.sectionTitle,
                        denpasar_address: this.contact.denpasar.address,
                        denpasar_wa: this.contact.denpasar.wa,
                        denpasar_email: this.contact.denpasar.email,
                        klungkung_address: this.contact.klungkung.address,
                        klungkung_phone: this.contact.klungkung.phone,
                        klungkung_wa: this.contact.klungkung.wa,
                        linktree: this.contact.links.linktree,
                        google_maps: this.contact.links.googleMaps,
                        google_maps_dir: this.contact.links.googleMapsDir,
                    }
                },
                contact_form: {
                    title: 'Form Kontak',
                    content: {
                        title: this.contact.formTitle,
                        subtitle: this.contact.formSubtitle,
                        recipient_email: this.contact.denpasar.email
                    }
                }
            };
            const token = document.querySelector('meta[name="csrf-token"]').content;
            fetch('/backoffice/beranda/update', {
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
