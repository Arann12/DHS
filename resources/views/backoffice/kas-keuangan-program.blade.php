@extends('backoffice.layouts.app')

@section('title', 'Keuangan Program')
@section('page-title', 'Keuangan Program')

@push('styles')
<style>
    .kas-cat-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px 20px;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
        text-decoration: none;
        transition: translate 0.48s cubic-bezier(0.22, 1, 0.36, 1), transform 0.48s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.48s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .kas-cat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1A365D, #3b82f6);
        opacity: 0.85;
        transition: opacity 0.2s;
    }
    .kas-cat-card:hover {
        translate: 0 -3px;
        border-color: #93c5fd;
        box-shadow: 0 12px 28px rgba(26, 54, 93, 0.09);
    }
    .kas-cat-card:hover .kas-cat-arrow {
        transform: translateX(4px);
        color: #1d4ed8;
    }
    .kas-cat-arrow {
        transition: transform 0.2s ease, color 0.2s ease;
    }
    .kas-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .kas-input-icon {
        position: absolute;
        left: 13px;
        font-size: 18px !important;
        color: #94a3b8;
        pointer-events: none;
    }
    .kas-input-with-icon {
        padding-left: 40px !important;
    }
</style>
@endpush

@section('content')
<div x-data="kasKeuanganProgramPage()" x-init="init()">

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="bo-card" style="border-left:4px solid #22c55e;margin-bottom:1.15rem;padding:.9rem 1.25rem;color:#166534;background:#f0fdf4;display:flex;align-items:center;gap:10px;font-weight:600;border-radius:12px;">
        <span class="material-icons-round" style="font-size:21px;color:#16a34a;">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Top Bar --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:1.35rem;">
        <div>
            <h2 style="margin:0 0 4px;font-size:22px;font-weight:800;color:#0f172a;font-family:'Inter',sans-serif;">Keuangan Program</h2>
            <div style="font-size:13.5px;color:#64748b;">
                Ringkasan arus kas, pendapatan, pengeluaran, serta uang di lapangan khusus program akademi Denpasar Hotel School.
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="/backoffice/kas" class="btn-secondary" style="font-size:13px;padding:8px 14px;">
                <span class="material-icons-round" style="font-size:17px;">arrow_back</span>
                Keuangan Umum
            </a>
            <a href="/backoffice/program-kategori" class="btn-primary" style="font-size:13px;padding:9px 18px;box-shadow:0 4px 14px rgba(26,54,93,0.2);">
                <span class="material-icons-round" style="font-size:18px;">account_tree</span>
                Kelola Kategori &amp; Program
            </a>
        </div>
    </div>

    {{-- 4 Summary Cards Khusus Program: Pemasukan, Pengeluaran, Piutang, Selisih --}}
    <div id="kkp-summary-cards" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin-bottom:1.5rem;">

        {{-- 1. Pemasukan Program --}}
        <div class="bo-card" style="padding:18px 20px;border-left:4px solid #16a34a;border-radius:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.06em;color:#64748b;text-transform:uppercase;">Pemasukan</span>
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:#dcfce7;color:#15803d;">Program</span>
            </div>
            <div style="font-size:21px;font-weight:800;color:#15803d;">Rp {{ number_format($totalMasuk ?? 0, 0, ',', '.') }}</div>
            <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Total penerimaan kas program terealisasi</div>
        </div>

        {{-- 2. Pengeluaran Program --}}
        <div class="bo-card" style="padding:18px 20px;border-left:4px solid #dc2626;border-radius:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.06em;color:#64748b;text-transform:uppercase;">Pengeluaran</span>
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:#fee2e2;color:#b91c1c;">Program</span>
            </div>
            <div style="font-size:21px;font-weight:800;color:#b91c1c;">Rp {{ number_format($totalKeluar ?? 0, 0, ',', '.') }}</div>
            <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Total biaya operasional khusus program</div>
        </div>

        {{-- 3. Piutang Program (Uang di Lapangan) --}}
        <div class="bo-card" style="padding:18px 20px;border-left:4px solid #f59e0b;border-radius:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.06em;color:#64748b;text-transform:uppercase;">Piutang</span>
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:#fef3c7;color:#b45309;">Uang Lapangan</span>
            </div>
            <div style="font-size:21px;font-weight:800;color:#b45309;">Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}</div>
            <div style="font-size:11.5px;color:#92400e;margin-top:4px;">Tagihan / cicilan siswa belum lunas</div>
        </div>

        {{-- 4. Selisih (Saldo / Surplus Program) --}}
        <div class="bo-card" style="padding:18px 20px;border-left:4px solid #2563eb;border-radius:14px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <span style="font-size:11px;font-weight:700;letter-spacing:.06em;color:#64748b;text-transform:uppercase;">Selisih</span>
                <span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px;background:#dbeafe;color:#1d4ed8;">{{ $persenKeuntungan ?? 0 }}%</span>
            </div>
            <div style="font-size:21px;font-weight:800;color:{{ ($selisih ?? 0) >= 0 ? '#1d4ed8' : '#dc2626' }};">
                {{ ($selisih ?? 0) < 0 ? '- Rp ' : 'Rp ' }}{{ number_format(abs($selisih ?? 0), 0, ',', '.') }}
            </div>
            <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Surplus / net arus kas program</div>
        </div>

    </div>

    {{-- Kategori Program Akademi DHS --}}
    <div class="bo-card" style="padding:22px 24px;border:1px solid #e2e8f0;border-radius:18px;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid #f1f5f9;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:40px;height:40px;border-radius:11px;background:linear-gradient(135deg,#eff6ff,#dbeafe);color:#1d4ed8;display:flex;align-items:center;justify-content:center;">
                    <span class="material-icons-round" style="font-size:21px;">school</span>
                </div>
                <div>
                    <h3 style="margin:0;font-size:16px;font-weight:800;color:#0f172a;font-family:'Inter',sans-serif;">Kategori Program Akademi DHS</h3>
                    <div style="font-size:12.5px;color:#64748b;">Klik kategori di bawah untuk membuka halaman transaksi &amp; input khusus program dalam kategori tersebut</div>
                </div>
            </div>
            <button type="button" class="btn-secondary" style="font-size:12.5px;padding:8px 14px;" x-on:click="openModal('program')">
                <span class="material-icons-round" style="font-size:16px;">playlist_add</span>
                Tambah Program ke Kategori
            </button>
        </div>

        <div id="kkp-kategori-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:16px;">
            @foreach($programKategori as $kat)
                <a href="/backoffice/kas-kategori-kas/{{ $kat->id }}" class="kas-cat-card">
                    <div>
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:6px;padding-top:4px;">
                            <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                                <span style="width:32px;height:32px;border-radius:9px;background:#f1f5f9;color:#1A365D;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <span class="material-icons-round" style="font-size:17px;">folder_special</span>
                                </span>
                                <span style="font-size:15px;font-weight:800;color:#0f172a;line-height:1.3;">{{ $kat->category_name }}</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:4px;flex-shrink:0;">
                                @if(!$kat->is_active)
                                    <span style="font-size:10px;font-weight:700;padding:3px 7px;border-radius:99px;background:#fef3c7;color:#b45309;">Keuangan</span>
                                @endif
                                <span style="font-size:11px;font-weight:700;padding:3px 9px;border-radius:99px;background:#eff6ff;color:#1d4ed8;">
                                    {{ $kat->programs->count() }} Program
                                </span>
                            </div>
                        </div>
                        @if($kat->subtitle)
                            <div style="font-size:11.5px;color:#64748b;margin-bottom:10px;padding-left:40px;">{{ $kat->subtitle }}</div>
                        @else
                            <div style="height:6px;"></div>
                        @endif
                        <div style="display:flex;flex-wrap:wrap;gap:6px;">
                            @foreach($kat->programs as $prog)
                                <span style="font-size:11.5px;padding:4px 9px;border-radius:7px;background:#f8fafc;border:1px solid #e2e8f0;color:#334155;font-weight:500;">
                                    {{ $prog->title }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div style="margin-top:14px;padding-top:11px;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;color:#1A365D;font-size:12.5px;font-weight:700;">
                        <span>Buka Halaman Kategori</span>
                        <span class="material-icons-round kas-cat-arrow" style="font-size:17px;">arrow_forward</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Section: Pendapatan dan Pengeluaran per Program --}}
    <div class="bo-card" style="padding:0;overflow:hidden;border:1px solid #e2e8f0;border-radius:18px;margin-top:1.5rem;"
         x-data="{ progSearch: '' }">
        <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;background:#ffffff;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:38px;height:38px;border-radius:10px;background:#f0fdf4;color:#16a34a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span class="material-icons-round" style="font-size:22px;">assessment</span>
                </div>
                <div>
                    <h3 style="margin:0;font-size:16px;font-weight:800;color:#0f172a;font-family:'Inter',sans-serif;">Pendapatan dan Pengeluaran per Program</h3>
                    <div style="font-size:12px;color:#64748b;">Rincian total pemasukan, pengeluaran, piutang, dan selisih masing-masing program akademi</div>
                </div>
            </div>

            {{-- Search box --}}
            <div style="position:relative;width:260px;">
                <span class="material-icons-round" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#94a3b8;pointer-events:none;">search</span>
                <input type="text"
                       class="bo-input"
                       x-model="progSearch"
                       placeholder="Search program..."
                       style="padding-left:34px;height:38px;font-size:13px;border-radius:9px;">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="bo-table" style="width:100%;">
                <thead>
                    <tr>
                        <th style="width:50px;text-align:center;">#</th>
                        <th style="text-align:left;">Program &amp; Kategori</th>
                        <th style="text-align:right;">Pendapatan (Pemasukan)</th>
                        <th style="text-align:right;">Pengeluaran</th>
                        <th style="text-align:right;">Piutang</th>
                        <th style="text-align:right;">Selisih</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kkp-per-program-tbody">
                    @forelse($perProgramData as $index => $pp)
                        <tr x-show="!progSearch || '{{ strtolower(addslashes($pp['title'])) }} {{ strtolower(addslashes($pp['category_name'])) }}'.includes(progSearch.toLowerCase())">
                            <td style="text-align:center;font-weight:600;color:#94a3b8;">{{ $index + 1 }}</td>
                            <td>
                                <div style="font-size:13.5px;font-weight:700;color:#0f172a;">{{ $pp['title'] }}</div>
                                <div style="display:flex;align-items:center;gap:6px;margin-top:2px;">
                                    <span style="font-size:11px;font-weight:600;padding:2px 7px;border-radius:6px;background:#f1f5f9;color:#475569;">
                                        {{ $pp['category_name'] }}
                                    </span>
                                    <span style="font-size:11px;color:#94a3b8;">&bull; {{ $pp['count'] }} transaksi</span>
                                </div>
                            </td>
                            <td style="text-align:right;font-weight:700;color:#15803d;white-space:nowrap;">
                                Rp {{ number_format($pp['masuk'], 0, ',', '.') }}
                            </td>
                            <td style="text-align:right;font-weight:700;color:#b91c1c;white-space:nowrap;">
                                Rp {{ number_format($pp['keluar'], 0, ',', '.') }}
                            </td>
                            <td style="text-align:right;font-weight:700;color:#b45309;white-space:nowrap;">
                                @if($pp['piutang'] > 0)
                                    <span style="display:inline-block;padding:2px 8px;border-radius:6px;background:#fef3c7;color:#92400e;">
                                        Rp {{ number_format($pp['piutang'], 0, ',', '.') }}
                                    </span>
                                @else
                                    <span style="color:#94a3b8;">Rp 0</span>
                                @endif
                            </td>
                            <td style="text-align:right;font-weight:800;white-space:nowrap;color:{{ $pp['selisih'] >= 0 ? '#1d4ed8' : '#dc2626' }};">
                                {{ $pp['selisih'] < 0 ? '- Rp ' : 'Rp ' }}{{ number_format(abs($pp['selisih']), 0, ',', '.') }}
                            </td>
                            <td style="text-align:center;white-space:nowrap;">
                                <a href="/backoffice/kas-kategori-kas/{{ $pp['category_id'] }}"
                                   class="btn-secondary"
                                   style="font-size:12px;padding:6px 12px;border-radius:7px;display:inline-flex;align-items:center;gap:4px;">
                                    <span>Buka Transaksi</span>
                                    <span class="material-icons-round" style="font-size:14px;">arrow_forward</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:2rem;color:#94a3b8;">
                                Belum ada data program yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah Kategori Program Akademi DHS / Tambah Program ke Kategori --}}
    <div class="bo-modal-backdrop"
         x-show="modalOpen"
         x-transition
         style="display:none;z-index:1150;backdrop-filter:blur(4px);background:rgba(15,23,42,0.55);"
         x-on:click.self="closeModal()"
         x-on:keydown.escape.window="modalOpen && closeModal()">
        <div class="bo-modal"
             style="max-width:560px;width:95%;padding:0;border-radius:20px;overflow:hidden;box-shadow:0 24px 60px rgba(15,23,42,0.28);max-height:92vh;display:flex;flex-direction:column;"
             x-on:click.stop>

            {{-- Gradient Header --}}
            <div style="background:linear-gradient(135deg,#0F2440 0%,#1A365D 65%,#254b82 100%);padding:22px 26px;color:#fff;position:relative;flex-shrink:0;">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <span class="material-icons-round" style="font-size:23px;color:#fff;" x-text="modalTab === 'kategori' ? 'create_new_folder' : 'playlist_add'"></span>
                        </div>
                        <div>
                            <h3 style="margin:0;font-size:1.15rem;font-weight:800;color:#fff;font-family:'Inter',sans-serif;"
                                x-text="modalTab === 'kategori' ? 'Tambah Kategori Program Akademi' : 'Tambah Program ke Kategori'"></h3>
                            <div style="font-size:12px;color:rgba(255,255,255,0.78);margin-top:3px;"
                                 x-text="modalTab === 'kategori' ? 'Buat kategori baru untuk mengelompokkan program & transaksi kas DHS' : 'Tambahkan jurusan atau program baru ke dalam kategori yang sudah ada'"></div>
                        </div>
                    </div>
                    <button type="button"
                            x-on:click="closeModal()"
                            style="width:32px;height:32px;border-radius:9px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.18);color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <span class="material-icons-round" style="font-size:18px;">close</span>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div x-ref="modalBodyScroll" style="padding:22px 26px 24px;background:#fff;overflow-y:auto;">

                {{-- Banner Draft Dipulihkan --}}
                <div x-show="(modalTab === 'kategori' && catDraftRestored) || (modalTab === 'program' && progDraftRestored)"
                     x-transition
                     style="display:none;margin-bottom:14px;padding:10px 14px;border-radius:10px;background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;font-size:12px;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;"
                     :style="((modalTab === 'kategori' && catDraftRestored) || (modalTab === 'program' && progDraftRestored)) ? 'display:flex;' : 'display:none;'">
                    <div style="display:flex;align-items:center;gap:8px;font-weight:600;">
                        <span class="material-icons-round" style="font-size:17px;color:#2563eb;">restore</span>
                        <span>Data isian sebelumnya masih tersimpan (belum dikirim).</span>
                    </div>
                    <button type="button"
                            x-on:click="resetCurrentDraft(modalTab)"
                            style="background:#fff;border:1px solid #93c5fd;color:#1d4ed8;font-size:11.5px;font-weight:700;padding:4px 10px;border-radius:7px;cursor:pointer;">
                        Kosongkan Form
                    </button>
                </div>

                {{-- Banner Sukses Simpan dan Tambah --}}
                <div x-show="saveSuccessMsg"
                     x-transition
                     style="display:none;margin-bottom:14px;padding:10px 14px;border-radius:10px;background:#f0fdf4;border:1px solid #86efac;color:#166534;font-size:12.5px;font-weight:600;align-items:center;justify-content:space-between;gap:10px;"
                     :style="saveSuccessMsg ? 'display:flex;' : 'display:none;'">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="material-icons-round" style="font-size:18px;color:#16a34a;">check_circle</span>
                        <span x-text="saveSuccessMsg"></span>
                    </div>
                    <button type="button" x-on:click="saveSuccessMsg = ''" style="background:none;border:none;color:#15803d;cursor:pointer;font-size:18px;line-height:1;">&times;</button>
                </div>

                {{-- Banner Error Simpan dan Tambah --}}
                <div x-show="saveErrorMsg"
                     x-transition
                     style="display:none;margin-bottom:14px;padding:10px 14px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:12.5px;font-weight:600;align-items:center;justify-content:space-between;gap:10px;"
                     :style="saveErrorMsg ? 'display:flex;' : 'display:none;'">
                    <div style="display:flex;align-items:center;gap:8px;white-space:pre-line;">
                        <span class="material-icons-round" style="font-size:18px;color:#dc2626;">error</span>
                        <span x-text="saveErrorMsg"></span>
                    </div>
                    <button type="button" x-on:click="saveErrorMsg = ''" style="background:none;border:none;color:#b91c1c;cursor:pointer;font-size:18px;line-height:1;">&times;</button>
                </div>

                {{-- Segmented Mode Switcher --}}
                <div class="bo-grid-auto-stack" style="display:grid;grid-template-columns:1fr 1fr;background:#f1f5f9;padding:4px;border-radius:12px;gap:4px;margin-bottom:20px;border:1px solid #e2e8f0;">
                    <button type="button" x-on:click="modalTab = 'kategori'; saveSuccessMsg = ''; saveErrorMsg = '';"
                            style="border:none;padding:9px 12px;border-radius:9px;font-size:12.5px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .15s;"
                            :style="modalTab === 'kategori' ? 'background:#ffffff;color:#0f172a;box-shadow:0 2px 8px rgba(15,23,42,0.08);' : 'background:transparent;color:#64748b;'">
                        <span class="material-icons-round" style="font-size:16px;" :style="modalTab === 'kategori' ? 'color:#1d4ed8;' : ''">category</span>
                        <span>Kategori Baru</span>
                    </button>
                    <button type="button" x-on:click="modalTab = 'program'; saveSuccessMsg = ''; saveErrorMsg = '';"
                            style="border:none;padding:9px 12px;border-radius:9px;font-size:12.5px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .15s;"
                            :style="modalTab === 'program' ? 'background:#ffffff;color:#0f172a;box-shadow:0 2px 8px rgba(15,23,42,0.08);' : 'background:transparent;color:#64748b;'">
                        <span class="material-icons-round" style="font-size:16px;" :style="modalTab === 'program' ? 'color:#1d4ed8;' : ''">playlist_add</span>
                        <span>Program di Kategori Ada</span>
                    </button>
                </div>

                {{-- Form 1: Tambah Kategori Program Akademi Baru --}}
                <form x-ref="catAddFormEl"
                      x-show="modalTab === 'kategori'"
                      method="POST"
                      action="/backoffice/kas-kategori-program/store"
                      x-on:submit="clearDraftBeforeNormalSave('kategori')">
                    @csrf
                    <div style="display:flex;flex-direction:column;gap:15px;">

                        <div>
                            <label class="bo-label" style="font-size:12.5px;font-weight:700;color:#1e293b;">
                                Nama Kategori Program <span style="color:#dc2626">*</span>
                            </label>
                            <div class="kas-input-wrap">
                                <span class="material-icons-round kas-input-icon">folder_special</span>
                                <input type="text"
                                       class="bo-input kas-input-with-icon"
                                       name="category_name"
                                       x-model="catForm.category_name"
                                       placeholder="Misal: Program Sertifikasi Profesi / Kursus Barista"
                                       maxlength="255"
                                       style="border-radius:11px;background:#f8fafc;"
                                       :required="modalTab === 'kategori'">
                            </div>
                        </div>

                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px;">
                                <label class="bo-label" style="margin-bottom:0;font-size:12.5px;font-weight:700;color:#1e293b;">Nama Program Awal</label>
                                <span style="font-size:11px;font-weight:600;color:#64748b;background:#f1f5f9;padding:2px 8px;border-radius:99px;">Opsional</span>
                            </div>
                            <div class="kas-input-wrap">
                                <span class="material-icons-round kas-input-icon">school</span>
                                <input type="text"
                                       class="bo-input kas-input-with-icon"
                                       name="program_title"
                                       x-model="catForm.program_title"
                                       placeholder="Kosongkan jika sama dengan nama kategori"
                                       maxlength="255"
                                       style="border-radius:11px;background:#f8fafc;">
                            </div>
                            <div style="font-size:11px;color:#64748b;margin-top:5px;">
                                Dibuatkan otomatis agar kategori baru langsung siap dipilih saat input transaksi pemasukan/pengeluaran.
                            </div>
                        </div>

                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px;">
                                <label class="bo-label" style="margin-bottom:0;font-size:12.5px;font-weight:700;color:#1e293b;">Subjudul / Keterangan Singkat</label>
                                <span style="font-size:11px;font-weight:600;color:#64748b;background:#f1f5f9;padding:2px 8px;border-radius:99px;">Opsional</span>
                            </div>
                            <div class="kas-input-wrap">
                                <span class="material-icons-round kas-input-icon">short_text</span>
                                <input type="text"
                                       class="bo-input kas-input-with-icon"
                                       name="subtitle"
                                       x-model="catForm.subtitle"
                                       placeholder="Misal: Pelatihan intensif bersertifikat resmi"
                                       maxlength="255"
                                       style="border-radius:11px;background:#f8fafc;">
                            </div>
                        </div>

                        {{-- Live Mini Preview Kartu Kategori --}}
                        <div style="background:linear-gradient(135deg,#f8fafc,#eff6ff);border:1.5px dashed #bfdbfe;border-radius:12px;padding:12px 14px;">
                            <div style="font-size:10.5px;font-weight:700;letter-spacing:.05em;color:#2563eb;text-transform:uppercase;margin-bottom:6px;">
                                Pratinjau Kartu Kategori
                            </div>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <span style="font-weight:800;font-size:14px;color:#0f172a;"
                                      x-text="(catForm.category_name || '').trim() || 'Nama Kategori Baru'"></span>
                                <span style="font-size:10.5px;font-weight:700;padding:2px 8px;border-radius:99px;"
                                      :style="catForm.is_active ? 'background:#dcfce7;color:#15803d;' : 'background:#fef3c7;color:#b45309;'"
                                      x-text="catForm.is_active ? 'Publik + Keuangan' : 'Khusus Keuangan'"></span>
                            </div>
                            <div x-show="(catForm.subtitle || '').trim()" style="font-size:11.5px;color:#64748b;margin-top:2px;" x-text="catForm.subtitle"></div>
                            <div style="margin-top:7px;">
                                <span style="display:inline-block;font-size:11px;padding:3px 9px;border-radius:6px;background:#fff;border:1px solid #dbeafe;color:#1e40af;font-weight:600;"
                                      x-text="(catForm.program_title || '').trim() || (catForm.category_name || '').trim() || 'Program Awal'"></span>
                            </div>
                        </div>

                        {{-- Toggle Publik vs Khusus Keuangan --}}
                        <div x-on:click="catForm.is_active = !catForm.is_active"
                             style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:12px;cursor:pointer;transition:all .15s;"
                             :style="catForm.is_active ? 'background:#f0fdf4;border:1.5px solid #86efac;' : 'background:#f8fafc;border:1.5px solid #e2e8f0;'">
                            <input type="hidden" name="is_active" :value="catForm.is_active ? '1' : '0'">
                            <div>
                                <div style="font-size:12.5px;font-weight:700;color:#0f172a;">Tampilkan di Halaman Publik Website</div>
                                <div style="font-size:11px;color:#64748b;margin-top:2px;"
                                     x-text="catForm.is_active ? 'Kategori ikut tampil di halaman Academy & Formulir Pendaftaran.' : 'Hanya muncul di Manajemen Keuangan backoffice (direkomendasikan).'"></div>
                            </div>
                            <div style="width:42px;height:24px;border-radius:99px;padding:2px;transition:background .2s;flex-shrink:0;display:flex;align-items:center;"
                                 :style="catForm.is_active ? 'background:#16a34a;' : 'background:#cbd5e1;'">
                                <div style="width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,0.2);transition:transform .2s;"
                                     :style="catForm.is_active ? 'transform:translateX(18px);' : 'transform:translateX(0);'"></div>
                            </div>
                        </div>

                    </div>

                    <div style="display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #f1f5f9;flex-wrap:wrap;">
                        <button type="button" class="btn-secondary" style="border-radius:10px;padding:9px 18px;" x-on:click="closeModal()" :disabled="isSubmitting">Batal</button>
                        <button type="button"
                                class="btn-secondary"
                                style="border-radius:10px;padding:9px 16px;border-color:#0284c7;color:#0369a1;background:#f0f9ff;"
                                x-on:click="saveAndAdd('kategori', $refs.catAddFormEl)"
                                :disabled="isSubmitting">
                            <span class="material-icons-round" style="font-size:18px;" x-text="isSubmitting ? 'hourglass_top' : 'playlist_add'"></span>
                            <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan dan Tambah'"></span>
                        </button>
                        <button type="submit" class="btn-primary" style="border-radius:10px;padding:9px 20px;box-shadow:0 4px 12px rgba(26,54,93,0.22);" :disabled="isSubmitting">
                            <span class="material-icons-round" style="font-size:18px;">save</span>
                            Simpan
                        </button>
                    </div>
                </form>

                {{-- Form 2: Tambah Sub-Program ke Kategori yang Sudah Ada --}}
                <form x-ref="progAddFormEl"
                      x-show="modalTab === 'program'"
                      style="display:none;"
                      method="POST"
                      action="/backoffice/kas-program-item/store"
                      x-on:submit="clearDraftBeforeNormalSave('program')">
                    @csrf
                    <input type="hidden" name="redirect_to" value="/backoffice/kas-keuangan-program">
                    <div style="display:flex;flex-direction:column;gap:15px;">

                        <div>
                            <label class="bo-label" style="font-size:12.5px;font-weight:700;color:#1e293b;">
                                Pilih Kategori Program <span style="color:#dc2626">*</span>
                            </label>
                            <div class="kas-input-wrap">
                                <span class="material-icons-round kas-input-icon">folder_open</span>
                                <select id="kkp-prog-category-select"
                                        class="bo-select kas-input-with-icon"
                                        name="category_id"
                                        x-model="progForm.category_id"
                                        style="border-radius:11px;background:#f8fafc;"
                                        :required="modalTab === 'program'">
                                    <option value="">-- Pilih Kategori Program --</option>
                                    @foreach($programKategori as $kat)
                                        <option value="{{ $kat->id }}">{{ $kat->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="bo-label" style="font-size:12.5px;font-weight:700;color:#1e293b;">
                                Nama Program Baru <span style="color:#dc2626">*</span>
                            </label>
                            <div class="kas-input-wrap">
                                <span class="material-icons-round kas-input-icon">school</span>
                                <input type="text"
                                       class="bo-input kas-input-with-icon"
                                       name="title"
                                       x-model="progForm.title"
                                       placeholder="Misal: Pastry & Bakery — 1 Tahun"
                                       maxlength="255"
                                       style="border-radius:11px;background:#f8fafc;"
                                       :required="modalTab === 'program'">
                            </div>
                        </div>

                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px;">
                                <label class="bo-label" style="margin-bottom:0;font-size:12.5px;font-weight:700;color:#1e293b;">Durasi Program</label>
                                <span style="font-size:11px;font-weight:600;color:#64748b;background:#f1f5f9;padding:2px 8px;border-radius:99px;">Opsional</span>
                            </div>
                            <div class="kas-input-wrap">
                                <span class="material-icons-round kas-input-icon">schedule</span>
                                <input type="text"
                                       class="bo-input kas-input-with-icon"
                                       name="duration"
                                       x-model="progForm.duration"
                                       placeholder="Misal: 1 Tahun / 6 Bulan"
                                       maxlength="100"
                                       style="border-radius:11px;background:#f8fafc;">
                            </div>
                        </div>

                        {{-- Toggle Publik vs Khusus Keuangan --}}
                        <div x-on:click="progForm.is_active = !progForm.is_active"
                             style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:12px;cursor:pointer;transition:all .15s;"
                             :style="progForm.is_active ? 'background:#f0fdf4;border:1.5px solid #86efac;' : 'background:#f8fafc;border:1.5px solid #e2e8f0;'">
                            <input type="hidden" name="is_active" :value="progForm.is_active ? '1' : '0'">
                            <div>
                                <div style="font-size:12.5px;font-weight:700;color:#0f172a;">Tampilkan di Halaman Publik Website</div>
                                <div style="font-size:11px;color:#64748b;margin-top:2px;"
                                     x-text="progForm.is_active ? 'Program ikut tampil di halaman Academy & Formulir Pendaftaran.' : 'Hanya muncul di Manajemen Keuangan backoffice (direkomendasikan).'"></div>
                            </div>
                            <div style="width:42px;height:24px;border-radius:99px;padding:2px;transition:background .2s;flex-shrink:0;display:flex;align-items:center;"
                                 :style="progForm.is_active ? 'background:#16a34a;' : 'background:#cbd5e1;'">
                                <div style="width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,0.2);transition:transform .2s;"
                                     :style="progForm.is_active ? 'transform:translateX(18px);' : 'transform:translateX(0);'"></div>
                            </div>
                        </div>

                    </div>

                    <div style="display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #f1f5f9;flex-wrap:wrap;">
                        <button type="button" class="btn-secondary" style="border-radius:10px;padding:9px 18px;" x-on:click="closeModal()" :disabled="isSubmitting">Batal</button>
                        <button type="button"
                                class="btn-secondary"
                                style="border-radius:10px;padding:9px 16px;border-color:#0284c7;color:#0369a1;background:#f0f9ff;"
                                x-on:click="saveAndAdd('program', $refs.progAddFormEl)"
                                :disabled="isSubmitting">
                            <span class="material-icons-round" style="font-size:18px;" x-text="isSubmitting ? 'hourglass_top' : 'playlist_add'"></span>
                            <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan dan Tambah'"></span>
                        </button>
                        <button type="submit" class="btn-primary" style="border-radius:10px;padding:9px 20px;box-shadow:0 4px 12px rgba(26,54,93,0.22);" :disabled="isSubmitting">
                            <span class="material-icons-round" style="font-size:18px;">save</span>
                            Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
@include('backoffice.partials.finance-draft-helpers')
<script>
function kasKeuanganProgramPage() {
    const defaultCatForm = () => ({
        category_name: '',
        program_title: '',
        subtitle: '',
        is_active: false,
    });
    const defaultProgForm = () => ({
        category_id: '',
        title: '',
        duration: '',
        is_active: false,
    });

    return {
        modalOpen: false,
        modalTab: 'kategori',
        isSubmitting: false,
        saveSuccessMsg: '',
        saveErrorMsg: '',
        catDraftKey: 'dhs_kkp_cat_draft_v1',
        progDraftKey: 'dhs_kkp_prog_draft_v1',
        catDraft: null,
        progDraft: null,
        catDraftRestored: false,
        progDraftRestored: false,
        catForm: defaultCatForm(),
        progForm: defaultProgForm(),

        init() {
            if (window.DHSFinanceDraft) {
                this.catDraft = window.DHSFinanceDraft.load(this.catDraftKey);
                this.progDraft = window.DHSFinanceDraft.load(this.progDraftKey);
            }
            this.$watch(() => JSON.stringify(this.catForm), () => {
                if (this.modalOpen && this.modalTab === 'kategori') {
                    const snap = JSON.parse(JSON.stringify(this.catForm));
                    this.catDraft = snap;
                    if (window.DHSFinanceDraft) window.DHSFinanceDraft.save(this.catDraftKey, snap);
                }
            });
            this.$watch(() => JSON.stringify(this.progForm), () => {
                if (this.modalOpen && this.modalTab === 'program') {
                    const snap = JSON.parse(JSON.stringify(this.progForm));
                    this.progDraft = snap;
                    if (window.DHSFinanceDraft) window.DHSFinanceDraft.save(this.progDraftKey, snap);
                }
            });
        },

        openModal(tab) {
            this.modalTab = tab || 'kategori';
            this.saveSuccessMsg = '';
            this.saveErrorMsg = '';

            const catDefs = defaultCatForm();
            const cDraft = this.catDraft || (window.DHSFinanceDraft ? window.DHSFinanceDraft.load(this.catDraftKey) : null);
            if (cDraft && window.DHSFinanceDraft && window.DHSFinanceDraft.hasUserInput(cDraft, catDefs)) {
                this.catForm = { ...catDefs, ...cDraft };
                this.catDraftRestored = true;
            } else {
                this.catForm = catDefs;
                this.catDraftRestored = false;
            }

            const progDefs = defaultProgForm();
            const pDraft = this.progDraft || (window.DHSFinanceDraft ? window.DHSFinanceDraft.load(this.progDraftKey) : null);
            if (pDraft && window.DHSFinanceDraft && window.DHSFinanceDraft.hasUserInput(pDraft, progDefs)) {
                this.progForm = { ...progDefs, ...pDraft };
                this.progDraftRestored = true;
            } else {
                this.progForm = progDefs;
                this.progDraftRestored = false;
            }

            this.modalOpen = true;
        },

        closeModal() {
            this.saveSuccessMsg = '';
            this.saveErrorMsg = '';
            const cSnap = JSON.parse(JSON.stringify(this.catForm));
            this.catDraft = cSnap;
            if (window.DHSFinanceDraft) window.DHSFinanceDraft.save(this.catDraftKey, cSnap);

            const pSnap = JSON.parse(JSON.stringify(this.progForm));
            this.progDraft = pSnap;
            if (window.DHSFinanceDraft) window.DHSFinanceDraft.save(this.progDraftKey, pSnap);

            this.modalOpen = false;
        },

        resetCurrentDraft(tab) {
            this.saveSuccessMsg = '';
            this.saveErrorMsg = '';
            if (tab === 'kategori') {
                this.catDraft = null;
                this.catDraftRestored = false;
                if (window.DHSFinanceDraft) window.DHSFinanceDraft.clear(this.catDraftKey);
                this.catForm = defaultCatForm();
            } else {
                this.progDraft = null;
                this.progDraftRestored = false;
                if (window.DHSFinanceDraft) window.DHSFinanceDraft.clear(this.progDraftKey);
                this.progForm = defaultProgForm();
            }
        },

        clearDraftBeforeNormalSave(tab) {
            if (tab === 'kategori') {
                this.catDraft = null;
                this.catDraftRestored = false;
                if (window.DHSFinanceDraft) window.DHSFinanceDraft.clear(this.catDraftKey);
            } else {
                this.progDraft = null;
                this.progDraftRestored = false;
                if (window.DHSFinanceDraft) window.DHSFinanceDraft.clear(this.progDraftKey);
            }
        },

        async saveAndAdd(tab, formEl) {
            if (!formEl || this.isSubmitting) return;
            this.saveSuccessMsg = '';
            this.saveErrorMsg = '';
            if (!formEl.reportValidity()) return;

            this.isSubmitting = true;
            try {
                const res = await window.DHSFinanceDraft.submitFormAjax(formEl);
                const keepCatId = tab === 'program' ? this.progForm.category_id : '';
                this.resetCurrentDraft(tab);
                if (tab === 'program' && keepCatId) {
                    this.progForm.category_id = keepCatId;
                }
                this.saveSuccessMsg = (res.message || 'Data berhasil ditambahkan.') + ' Silakan tambah data berikutnya.';
                await window.DHSFinanceDraft.refreshDomSections([
                    '#kkp-summary-cards',
                    '#kkp-kategori-grid',
                    '#kkp-per-program-tbody',
                    '#kkp-prog-category-select'
                ]);
                if (this.$refs.modalBodyScroll) {
                    this.$refs.modalBodyScroll.scrollTo({ top: 0, behavior: 'smooth' });
                }
            } catch (err) {
                this.saveErrorMsg = err.message || 'Gagal menyimpan data.';
                if (this.$refs.modalBodyScroll) {
                    this.$refs.modalBodyScroll.scrollTo({ top: 0, behavior: 'smooth' });
                }
            } finally {
                this.isSubmitting = false;
            }
        }
    };
}
</script>
@endpush
