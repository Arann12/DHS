<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BackofficeController;

/*
|--------------------------------------------------------------------------
| FRONTEND PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/',                function () { return app(FrontendController::class)->welcome(); });
Route::get('/tentang-kami',    function () { return app(FrontendController::class)->tentang(); });
Route::get('/tentang',         function () { return app(FrontendController::class)->tentang(); });
Route::get('/akademi',         function () { return app(FrontendController::class)->akademi(); });
Route::get('/berita',          function () { return app(FrontendController::class)->berita(request()); });
Route::get('/berita/{slug}',   [FrontendController::class, 'detailBerita']);
Route::get('/berita/{slug}/views', [FrontendController::class, 'getArticleViews']);
Route::get('/faq',             function () { return app(FrontendController::class)->faq(); });
Route::get('/karier',          function () { return app(FrontendController::class)->karier(); });
Route::get('/formulir-pendaftaran', [FrontendController::class, 'registration']);
Route::redirect('/cara-mendaftar', '/formulir-pendaftaran', 301);

Route::post('/pendaftaran', [FrontendController::class, 'submitRegistration'])->middleware('throttle:3,1');

// Portal Layanan (Formulir Pengajuan Beasiswa & Dokumen)
Route::get('/layanan',              [FrontendController::class, 'layanan']);
Route::post('/layanan',             [FrontendController::class, 'submitLayanan'])->middleware('throttle:3,1');
Route::get('/pengajuan-beasiswa',   [FrontendController::class, 'layanan']);
Route::get('/pengajuan-dokumen',    [FrontendController::class, 'layanan']);
Route::get('/pendaftaran-beasiswa', function () { return redirect('/layanan?' . http_build_query(request()->all())); });
Route::get('/pendaftaran-dokumen',  function () { return redirect('/layanan?' . http_build_query(request()->all())); });

// Halaman Detail Informasi Layanan Dokumen & Beasiswa
Route::get('/dokumen/{type}',   [FrontendController::class, 'detailDokumen']);
Route::get('/beasiswa/{type}',  [FrontendController::class, 'detailBeasiswa']);

// Redirect rute lama /program ke /akademi (satu pintu katalog program), dan Detail Program
Route::get('/program', function (\Illuminate\Http\Request $request) {
    $cat = $request->query('category') ?: $request->query('filter');
    return redirect($cat ? '/akademi?filter=' . urlencode((string) $cat) : '/akademi', 301);
});
Route::get('/program/{slug}',   [FrontendController::class, 'detailProgram']);
Route::get('/sitemap.xml',      [FrontendController::class, 'sitemap']);


/*
|--------------------------------------------------------------------------
| BACKOFFICE AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/backoffice',         [AuthController::class, 'showLogin']);
Route::post('/backoffice/login',  [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/backoffice/logout',  [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| BACKOFFICE PAGES (GET) - Protected by BackofficeAuth Middleware
|--------------------------------------------------------------------------
*/
Route::middleware(['backoffice.auth', 'throttle:60,1'])->group(function () {
    Route::get('/backoffice/dashboard',     [BackofficeController::class, 'dashboard']);
    Route::get('/backoffice/beranda',       [BackofficeController::class, 'beranda']);
    Route::get('/backoffice/branding',      [BackofficeController::class, 'branding']);
    Route::get('/backoffice/color-palette', [BackofficeController::class, 'colorPalette']);
    Route::get('/backoffice/statistik',     [BackofficeController::class, 'aboutUs']);
    Route::get('/backoffice/program',       [BackofficeController::class, 'program']);
    Route::get('/backoffice/program-kategori', [BackofficeController::class, 'programKategoriIndex']);
    Route::get('/backoffice/program-tarif', [BackofficeController::class, 'programTarifIndex']);
    Route::get('/backoffice/berita',        [BackofficeController::class, 'berita']);
    Route::get('/backoffice/galeri',        [BackofficeController::class, 'galeri']);
    Route::get('/backoffice/testimoni',     [BackofficeController::class, 'testimoni']);
    Route::get('/backoffice/faq',           [BackofficeController::class, 'faq']);
    Route::get('/backoffice/admisi',        [BackofficeController::class, 'admisi']);
    Route::get('/backoffice/pendaftar',     [BackofficeController::class, 'pendaftar']);
    Route::get('/backoffice/navigasi',      [BackofficeController::class, 'navigasi']);
    Route::get('/backoffice/footer-cms',    [BackofficeController::class, 'footer']);
    Route::get('/backoffice/users',         [BackofficeController::class, 'users']);
    Route::get('/backoffice/password',      [BackofficeController::class, 'passwordEdit']);
    Route::post('/backoffice/password',     [BackofficeController::class, 'passwordUpdate']);

    // Pengajuan Layanan (Beasiswa & Dokumen)
    Route::get('/backoffice/layanan',                          [BackofficeController::class, 'layanan']);
    Route::get('/backoffice/layanan-settings',                 [BackofficeController::class, 'layananSettings']);
    Route::post('/backoffice/layanan-settings/update',        [BackofficeController::class, 'layananSettingsUpdate']);
    Route::get('/backoffice/layanan/{id}',                     [BackofficeController::class, 'layananDetail']);
    Route::post('/backoffice/layanan/{id}/update-status',      [BackofficeController::class, 'layananUpdateStatus']);
    Route::post('/backoffice/layanan/{id}/update-reply',       [BackofficeController::class, 'layananUpdateReply']);
    Route::post('/backoffice/layanan/{id}/delete',             [BackofficeController::class, 'layananDestroy']);

    // CMS Editor Halaman Dokumen Sertifikasi (Passport, BST, SDSD, CCM, SSAT, PSCRB, C1/D Visa)
    Route::get('/backoffice/dokumen-sertifikasi',                [BackofficeController::class, 'dokumenSertifikasiIndex']);
    Route::get('/backoffice/dokumen-sertifikasi/{type}',        [BackofficeController::class, 'dokumenSertifikasiEdit']);
    Route::post('/backoffice/dokumen-sertifikasi/{type}/update', [BackofficeController::class, 'dokumenSertifikasiUpdate']);

    // CMS Editor Konten Halaman Detail Program (Ausbildung Jerman, Kapal Pesiar, dll)
    Route::get('/backoffice/program-detail',                     [BackofficeController::class, 'programDetailIndex']);
    Route::get('/backoffice/program-detail/{slug}',              [BackofficeController::class, 'programDetailEdit']);
    Route::post('/backoffice/program-detail/{slug}/update',      [BackofficeController::class, 'programDetailUpdate']);

/*
|--------------------------------------------------------------------------
| BACKOFFICE CRUD ENDPOINTS (POST/PUT/DELETE) - Protected by BackofficeAuth
|--------------------------------------------------------------------------
*/
    // Beranda CMS
    Route::post('/backoffice/beranda/update',       [BackofficeController::class, 'berandaUpdate']);

    // About Us CMS
    Route::post('/backoffice/about-us/update',      [BackofficeController::class, 'aboutUsUpdate']);

    // Generic image upload
    Route::post('/backoffice/upload/image', [BackofficeController::class, 'uploadImage']);

    // Video upload
    Route::post('/backoffice/upload/video', [BackofficeController::class, 'uploadVideo']);

    // Branding
    Route::post('/backoffice/branding/update',      [BackofficeController::class, 'brandingUpdate']);

    // Color Palette
    Route::post('/backoffice/color-palette/update', [BackofficeController::class, 'colorPaletteUpdate']);

    // Statistik
    Route::post('/backoffice/statistik/store',      [BackofficeController::class, 'statistikStore']);
    Route::post('/backoffice/statistik/{id}/update',[BackofficeController::class, 'statistikUpdate']);
    Route::post('/backoffice/statistik/{id}/delete',[BackofficeController::class, 'statistikDestroy']);

    // Program
    Route::get('/backoffice/program/{id}/edit',  [BackofficeController::class, 'programEdit']);
    Route::post('/backoffice/program/store',        [BackofficeController::class, 'programStore']);
    Route::post('/backoffice/program/{id}/update',  [BackofficeController::class, 'programUpdate']);
    Route::post('/backoffice/program/{id}/delete',  [BackofficeController::class, 'programDestroy']);
    Route::post('/backoffice/program-category/{id}/update', [BackofficeController::class, 'programCategoryUpdate']);
    Route::post('/backoffice/program-tarif/update-single',   [BackofficeController::class, 'programTarifUpdateSingle']);
    Route::post('/backoffice/program-tarif/update-all',      [BackofficeController::class, 'programTarifUpdateAll']);

    // Dedicated Menu: Kelola Kategori & Anak Program
    Route::post('/backoffice/program-kategori/store',            [BackofficeController::class, 'programCategoryStore']);
    Route::post('/backoffice/program-kategori/{id}/update',      [BackofficeController::class, 'programCategoryUpdateDirect']);
    Route::post('/backoffice/program-kategori/{id}/delete',      [BackofficeController::class, 'programCategoryDestroyDirect']);
    Route::post('/backoffice/program-kategori/item/store',       [BackofficeController::class, 'programItemStoreDirect']);
    Route::post('/backoffice/program-kategori/item/{id}/update', [BackofficeController::class, 'programItemUpdateDirect']);
    Route::post('/backoffice/program-kategori/item/{id}/delete', [BackofficeController::class, 'programItemDestroyDirect']);

    // Berita
    Route::post('/backoffice/berita/store',         [BackofficeController::class, 'beritaStore']);
    Route::post('/backoffice/berita/hero/update',   [BackofficeController::class, 'beritaHeroUpdate']);
    Route::post('/backoffice/berita/{id}/update',   [BackofficeController::class, 'beritaUpdate']);
    Route::post('/backoffice/berita/{id}/delete',   [BackofficeController::class, 'beritaDestroy']);

    // Galeri
    Route::post('/backoffice/galeri/store',         [BackofficeController::class, 'galeriStore']);
    Route::post('/backoffice/galeri/{id}/update',   [BackofficeController::class, 'galeriUpdate']);
    Route::post('/backoffice/galeri/{id}/delete',   [BackofficeController::class, 'galeriDestroy']);

    // Testimoni
    Route::post('/backoffice/testimoni/store',         [BackofficeController::class, 'testimoniStore']);
    Route::post('/backoffice/testimoni/{id}/update',   [BackofficeController::class, 'testimoniUpdate']);
    Route::post('/backoffice/testimoni/{id}/delete',   [BackofficeController::class, 'testimoniDestroy']);

    // FAQ
    Route::post('/backoffice/faq/store',            [BackofficeController::class, 'faqStore']);
    Route::post('/backoffice/faq/hero/update',      [BackofficeController::class, 'faqHeroUpdate']);
    Route::post('/backoffice/faq/{id}/update',      [BackofficeController::class, 'faqUpdate']);
    Route::post('/backoffice/faq/{id}/delete',      [BackofficeController::class, 'faqDestroy']);

    // Admisi
    Route::post('/backoffice/admisi/update-helpdesk', [BackofficeController::class, 'updateHelpdesk']);
    Route::post('/backoffice/admisi/{id}/update',   [BackofficeController::class, 'admisiUpdate']);

    // Pendaftar
    Route::get('/backoffice/pendaftar/export',        [BackofficeController::class, 'pendaftarExportExcel']);
    Route::post('/backoffice/pendaftar/update-status', [BackofficeController::class, 'pendaftarUpdateStatus']);
    Route::post('/backoffice/pendaftar/delete',        [BackofficeController::class, 'pendaftarDestroy']);

    // Navigasi
    Route::post('/backoffice/navigasi/store',        [BackofficeController::class, 'navigasiStore']);
    Route::post('/backoffice/navigasi/{id}/update',  [BackofficeController::class, 'navigasiUpdate']);
    Route::post('/backoffice/navigasi/{id}/delete',  [BackofficeController::class, 'navigasiDestroy']);

    // Footer CMS
    Route::post('/backoffice/footer-cms/update',    [BackofficeController::class, 'footerUpdate']);

    // Partners
    Route::get('/backoffice/partner',               [BackofficeController::class, 'partner']);
    Route::post('/backoffice/partner/store',        [BackofficeController::class, 'partnerStore']);
    Route::post('/backoffice/partner/{id}/update',  [BackofficeController::class, 'partnerUpdate']);
    Route::post('/backoffice/partner/{id}/delete',  [BackofficeController::class, 'partnerDestroy']);

    // Users
    Route::post('/backoffice/users/store',          [BackofficeController::class, 'usersStore']);
    Route::post('/backoffice/users/{id}/update',    [BackofficeController::class, 'usersUpdate']);
    Route::post('/backoffice/users/{id}/delete',    [BackofficeController::class, 'usersDestroy']);

    // Kas & Keuangan
    Route::get('/backoffice/kas',                        [BackofficeController::class, 'kas']);
    Route::get('/backoffice/kas/export-csv',             [BackofficeController::class, 'kasExportCsv']);
    Route::get('/backoffice/kas/export-pdf',             [BackofficeController::class, 'kasExportPdf']);
    Route::get('/backoffice/kas-keuangan-program',       [BackofficeController::class, 'kasKeuanganProgram']);
    Route::post('/backoffice/kas-kategori-program/store', [BackofficeController::class, 'kasProgramCategoryStore']);
    Route::post('/backoffice/kas-program-item/store',    [BackofficeController::class, 'kasProgramItemStore']);
    Route::get('/backoffice/kas-kategori-kas',           [BackofficeController::class, 'kasKategoriKasIndex']);
    Route::get('/backoffice/kas-kategori-kas/{id}',      [BackofficeController::class, 'kasKategoriKas']);
    Route::post('/backoffice/kas/store',                 [BackofficeController::class, 'kasStore']);
    Route::post('/backoffice/kas/{id}/update',           [BackofficeController::class, 'kasUpdate']);
    Route::post('/backoffice/kas/{id}/delete',           [BackofficeController::class, 'kasDestroy']);
    Route::post('/backoffice/kas/{id}/piutang-lunas',    [BackofficeController::class, 'kasPiutangLunas']);

    // Kelola Program Keuangan (via Keuangan per Program) + Detail Keuangan per Program
    Route::post('/backoffice/kas-program/store',                [BackofficeController::class, 'kasJenisProgramStore']);
    Route::post('/backoffice/kas-program/{id}/update',          [BackofficeController::class, 'kasJenisProgramUpdate']);
    Route::post('/backoffice/kas-program/{id}/update-nilai',    [BackofficeController::class, 'kasJenisProgramUpdateNilai']);
    Route::post('/backoffice/kas-program/{id}/delete',          [BackofficeController::class, 'kasJenisProgramDestroy']);
    Route::get('/backoffice/kas-program-detail/{id}',           [BackofficeController::class, 'kasProgramDetail']);

    // Redirect legacy /backoffice/kas-jenis-program & /backoffice/kas-proyek paths
    Route::get('/backoffice/kas-jenis-program',                 fn() => redirect('/backoffice/kas-keuangan-program'));
    Route::post('/backoffice/kas-jenis-program/store',          [BackofficeController::class, 'kasJenisProgramStore']);
    Route::post('/backoffice/kas-jenis-program/{id}/update',    [BackofficeController::class, 'kasJenisProgramUpdate']);
    Route::post('/backoffice/kas-jenis-program/{id}/update-nilai', [BackofficeController::class, 'kasJenisProgramUpdateNilai']);
    Route::post('/backoffice/kas-jenis-program/{id}/delete',    [BackofficeController::class, 'kasJenisProgramDestroy']);
    Route::get('/backoffice/kas-proyek',       fn() => redirect('/backoffice/kas-keuangan-program'));
    Route::get('/backoffice/kas-proyek/{id}',  fn($id) => redirect('/backoffice/kas-program-detail/' . $id));

    // Satuan Dinamis Kas
    Route::post('/backoffice/kas-satuan/store',          [BackofficeController::class, 'kasSatuanStore']);

    // Pilihan Jenis Kas (Kategori)
    Route::get('/backoffice/kas-kategori',                     [BackofficeController::class, 'kasKategori']);
    Route::post('/backoffice/kas-kategori/store',              [BackofficeController::class, 'kasKategoriStore']);
    Route::post('/backoffice/kas-kategori/{id}/update',        [BackofficeController::class, 'kasKategoriUpdate']);
    Route::post('/backoffice/kas-kategori/{id}/toggle-cicil',  [BackofficeController::class, 'kasKategoriToggleCicil']);
    Route::post('/backoffice/kas-kategori/{id}/delete',        [BackofficeController::class, 'kasKategoriDestroy']);
});
