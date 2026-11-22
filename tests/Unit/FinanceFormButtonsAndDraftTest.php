<?php

namespace Tests\Unit;

use App\Http\Controllers\BackofficeController;
use Illuminate\Http\Request;
use ReflectionMethod;
use Tests\TestCase;

class FinanceFormButtonsAndDraftTest extends TestCase
{
    private function viewPath(string $relative): string
    {
        return dirname(__DIR__, 2) . '/resources/views/' . ltrim($relative, '/');
    }

    private function assertOrderedSubstrings(string $haystack, array $needles, int $offset = 0, string $context = ''): int
    {
        $cursor = $offset;
        foreach ($needles as $needle) {
            $pos = strpos($haystack, $needle, $cursor);
            $this->assertNotFalse(
                $pos,
                "Expected '{$needle}' after offset {$cursor}" . ($context ? " in {$context}" : '')
            );
            $cursor = $pos + strlen($needle);
        }

        return $cursor;
    }

    public function test_all_finance_forms_enforce_batal_simpan_dan_tambah_simpan_button_order(): void
    {
        // 1. Shared transaction form partial (kas, kas-program, kas-program-detail)
        $trxForm = file_get_contents($this->viewPath('backoffice/partials/kas-transaction-form.blade.php'));
        $this->assertNotFalse($trxForm);
        $footerStart = strpos($trxForm, 'Form Action Footer: Batal - Simpan dan Tambah - Simpan');
        $this->assertNotFalse($footerStart);
        $this->assertOrderedSubstrings(
            $trxForm,
            [
                'syncBeforeClose(); {{ $cancelAction }}',
                'Batal',
                'type="button"',
                'submitSaveAndAdd($refs.kasForm)',
                'Simpan dan Tambah',
                'type="submit"',
                'Simpan Perubahan',
                '{{ $submitText }}',
            ],
            $footerStart,
            'kas-transaction-form footer'
        );

        // Ensure consumers default submitText to 'Simpan'
        $kasView = file_get_contents($this->viewPath('backoffice/kas.blade.php'));
        $kasProgView = file_get_contents($this->viewPath('backoffice/kas-program.blade.php'));
        $kasDetailView = file_get_contents($this->viewPath('backoffice/kas-program-detail.blade.php'));
        $this->assertStringContainsString("'submitText'          => 'Simpan'", $kasView);
        $this->assertStringContainsString("'submitText'          => 'Simpan'", $kasProgView);
        $this->assertStringContainsString("'submitText'          => 'Simpan'", $kasDetailView);

        // 2. Kas Keuangan Program (both Form 1: kategori & Form 2: program)
        $kkpView = file_get_contents($this->viewPath('backoffice/kas-keuangan-program.blade.php'));
        $this->assertNotFalse($kkpView);
        $form1Offset = $this->assertOrderedSubstrings(
            $kkpView,
            [
                'x-ref="catAddFormEl"',
                'x-on:click="closeModal()"',
                'Batal',
                "saveAndAdd('kategori', \$refs.catAddFormEl)",
                'Simpan dan Tambah',
                'type="submit"',
                'Simpan',
            ],
            0,
            'kas-keuangan-program form 1 (kategori)'
        );
        $this->assertOrderedSubstrings(
            $kkpView,
            [
                'x-ref="progAddFormEl"',
                'x-on:click="closeModal()"',
                'Batal',
                "saveAndAdd('program', \$refs.progAddFormEl)",
                'Simpan dan Tambah',
                'type="submit"',
                'Simpan',
            ],
            $form1Offset,
            'kas-keuangan-program form 2 (program)'
        );

        // 3. Kas Kategori modal form
        $kasKatView = file_get_contents($this->viewPath('backoffice/kas-kategori.blade.php'));
        $this->assertNotFalse($kasKatView);
        $this->assertOrderedSubstrings(
            $kasKatView,
            [
                'x-ref="modalFormEl"',
                'x-on:click="closeModal()"',
                'Batal',
                "x-show=\"modal.mode === 'add'\"",
                'x-on:click="saveAndAdd()"',
                'Simpan dan Tambah',
                'type="submit"',
                "modal.mode === 'add' ? 'Simpan' : 'Simpan Perubahan'",
            ],
            0,
            'kas-kategori modal form'
        );

        // 4. Program Kategori (Modal 1: Tambah Kategori & Modal 3: Tambah Anak Program)
        $pkView = file_get_contents($this->viewPath('backoffice/program-kategori.blade.php'));
        $this->assertNotFalse($pkView);
        $modal1Offset = $this->assertOrderedSubstrings(
            $pkView,
            [
                'x-ref="addCatFormEl"',
                'x-on:click="closeAddCatModal()"',
                'Batal',
                'x-on:click="saveCatAndAdd($refs.addCatFormEl)"',
                'Simpan dan Tambah',
                'type="submit"',
                'Simpan',
            ],
            0,
            'program-kategori modal 1 (add category)'
        );
        $this->assertOrderedSubstrings(
            $pkView,
            [
                'x-ref="addProgFormEl"',
                'x-on:click="closeAddProgModal()"',
                'Batal',
                'x-on:click="saveProgAndAdd($refs.addProgFormEl)"',
                'Simpan dan Tambah',
                'type="submit"',
                'Simpan',
            ],
            $modal1Offset,
            'program-kategori modal 3 (add child program)'
        );
    }

    public function test_all_finance_views_preserve_drafts_on_accidental_close_or_batal(): void
    {
        $helperView = file_get_contents($this->viewPath('backoffice/partials/finance-draft-helpers.blade.php'));
        $this->assertStringContainsString('window.DHSFinanceDraft', $helperView);
        $this->assertStringContainsString('sessionStorage.setItem', $helperView);
        $this->assertStringContainsString('sessionStorage.getItem', $helperView);
        $this->assertStringContainsString('sessionStorage.removeItem', $helperView);
        $this->assertStringContainsString('hasUserInput(draft, defaults)', $helperView);
        $this->assertStringContainsString('async submitFormAjax(formEl)', $helperView);
        $this->assertStringContainsString('async refreshDomSections(selectors)', $helperView);

        $kasHelpersJs = file_get_contents($this->viewPath('backoffice/partials/kas-helpers-js.blade.php'));
        $this->assertStringContainsString('syncSummernoteToScope()', $kasHelpersJs);
        $this->assertStringContainsString('syncBeforeClose()', $kasHelpersJs);
        $this->assertStringContainsString('async submitSaveAndAdd(formEl)', $kasHelpersJs);

        // Keuangan Umum (/backoffice/kas)
        $kasView = file_get_contents($this->viewPath('backoffice/kas.blade.php'));
        $this->assertStringContainsString('dhs_kas_umum_add_draft_v1', $kasView);
        $this->assertStringContainsString('closeModal()', $kasView);
        $this->assertStringContainsString('draftRestored', $kasView);
        $this->assertStringContainsString('resetAddDraft()', $kasView);
        $this->assertStringContainsString('clearAddDraftOnSubmit()', $kasView);
        $this->assertStringContainsString('handleAfterKasSaveAndAdd(', $kasView);

        // Keuangan Program per Kategori (/backoffice/kas-kategori-kas/{id})
        $kasProgView = file_get_contents($this->viewPath('backoffice/kas-program.blade.php'));
        $this->assertStringContainsString('dhs_kas_program_add_draft_', $kasProgView);
        $this->assertStringContainsString('closeModal()', $kasProgView);
        $this->assertStringContainsString('draftRestored', $kasProgView);
        $this->assertStringContainsString('resetAddDraft()', $kasProgView);
        $this->assertStringContainsString('clearAddDraftOnSubmit()', $kasProgView);
        $this->assertStringContainsString('handleAfterKasSaveAndAdd(', $kasProgView);

        // Detail Keuangan Program (/backoffice/kas-program-detail/{id})
        $kasDetailView = file_get_contents($this->viewPath('backoffice/kas-program-detail.blade.php'));
        $this->assertStringContainsString('modalMasukOpen', $kasDetailView);
        $this->assertStringContainsString('modalKeluarOpen', $kasDetailView);
        $this->assertStringContainsString('closeTrxModal', $kasDetailView);
        $this->assertStringContainsString('dhs_kas_detail_masuk_', $kasDetailView);
        $this->assertStringContainsString('dhs_kas_detail_keluar_', $kasDetailView);
        $this->assertStringContainsString('draftRestoredMasuk', $kasDetailView);
        $this->assertStringContainsString('draftRestoredKeluar', $kasDetailView);
        $this->assertStringContainsString('summernote-kas-keterangan-masuk', $kasDetailView);
        $this->assertStringContainsString('summernote-kas-keterangan-keluar', $kasDetailView);

        // Keuangan Program Overview (/backoffice/kas-keuangan-program)
        $kkpView = file_get_contents($this->viewPath('backoffice/kas-keuangan-program.blade.php'));
        $this->assertStringContainsString('dhs_kkp_cat_draft_v1', $kkpView);
        $this->assertStringContainsString('dhs_kkp_prog_draft_v1', $kkpView);
        $this->assertStringContainsString('Kosongkan Form', $kkpView);
        $this->assertStringContainsString('resetCurrentDraft', $kkpView);

        // Kategori Kas (/backoffice/kas-kategori)
        $kasKatView = file_get_contents($this->viewPath('backoffice/kas-kategori.blade.php'));
        $this->assertStringContainsString('dhs_kas_kategori_add_draft_v1', $kasKatView);
        $this->assertStringContainsString('draftRestored', $kasKatView);
        $this->assertStringContainsString('Kosongkan Form', $kasKatView);
        $this->assertStringContainsString("String(f.is_active) === '0'", $kasKatView);

        // Kategori Program (/backoffice/program-kategori)
        $pkView = file_get_contents($this->viewPath('backoffice/program-kategori.blade.php'));
        $this->assertStringContainsString('dhs_pk_add_cat_draft_v1', $pkView);
        $this->assertStringContainsString('dhs_pk_add_prog_draft_v1', $pkView);
        $this->assertStringContainsString('catDraftRestored', $pkView);
        $this->assertStringContainsString('progDraftRestored', $pkView);
        $this->assertStringContainsString('Kosongkan Form', $pkView);
    }

    public function test_kas_transaction_form_blade_renders_cleanly_with_required_button_sequence(): void
    {
        $html = view('backoffice.partials.kas-transaction-form', [
            'units' => collect(['Unit', 'Orang', 'Paket']),
            'programs' => collect(),
            'optMasuk' => ['Pembayaran SPP'],
            'optKeluar' => ['Operasional'],
            'submitText' => 'Simpan',
        ])->render();

        $this->assertStringContainsString('Data isian sebelumnya masih tersimpan (belum dikirim).', $html);
        $this->assertStringContainsString('Kosongkan Form', $html);

        $this->assertOrderedSubstrings(
            $html,
            [
                'syncBeforeClose(); closeModal()',
                'Batal',
                'type="button"',
                'submitSaveAndAdd($refs.kasForm)',
                'Simpan dan Tambah',
                'type="submit"',
                'Simpan',
            ],
            0,
            'rendered kas-transaction-form HTML'
        );
    }

    public function test_backoffice_controller_guard_and_respond_store_action_handle_json_and_redirect(): void
    {
        $controller = new BackofficeController();

        $guardMethod = new ReflectionMethod(BackofficeController::class, 'guard');
        $guardMethod->setAccessible(true);

        // 1. Unauthenticated AJAX request receives 401 JSON instead of redirect
        session()->forget('backoffice_user');
        $jsonReq = Request::create('/backoffice/kas/store', 'POST', [], [], [], [
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
        ]);
        app()->instance('request', $jsonReq);
        $guardJsonRes = $guardMethod->invoke($controller);
        $this->assertSame(401, $guardJsonRes->getStatusCode());
        $this->assertSame(['error' => 'Unauthorized'], $guardJsonRes->getData(true));

        // 2. Unauthenticated normal form POST redirects to login
        $htmlReq = Request::create('/backoffice/kas/store', 'POST');
        app()->instance('request', $htmlReq);
        $guardHtmlRes = $guardMethod->invoke($controller);
        $this->assertSame(302, $guardHtmlRes->getStatusCode());

        // 3. respondStoreAction returns JSON payload for Simpan dan Tambah AJAX requests
        $respondMethod = new ReflectionMethod(BackofficeController::class, 'respondStoreAction');
        $respondMethod->setAccessible(true);

        $ajaxRes = $respondMethod->invoke(
            $controller,
            $jsonReq,
            '/backoffice/kas-kategori',
            'Jenis kategori berhasil ditambahkan.',
            ['category' => ['id' => 99, 'nama' => 'Tes']]
        );
        $this->assertSame(200, $ajaxRes->getStatusCode());
        $this->assertSame([
            'success' => true,
            'message' => 'Jenis kategori berhasil ditambahkan.',
            'category' => ['id' => 99, 'nama' => 'Tes'],
        ], $ajaxRes->getData(true));

        // 4. respondStoreAction redirects with flash success for normal Simpan form submissions
        $redirectRes = $respondMethod->invoke(
            $controller,
            $htmlReq,
            '/backoffice/kas-kategori',
            'Jenis kategori berhasil ditambahkan.',
            ['category' => ['id' => 99]]
        );
        $this->assertSame(302, $redirectRes->getStatusCode());
        $this->assertStringEndsWith('/backoffice/kas-kategori', $redirectRes->getTargetUrl());
        $this->assertSame('Jenis kategori berhasil ditambahkan.', session('success'));
    }

    public function test_finance_store_controller_methods_use_respond_store_action_and_safe_boolean_parsing(): void
    {
        $ctrl = file_get_contents(dirname(__DIR__, 2) . '/app/Http/Controllers/BackofficeController.php');
        $this->assertNotFalse($ctrl);

        foreach ([
            'programCategoryStore',
            'programItemStoreDirect',
            'kasStore',
            'kasProgramCategoryStore',
            'kasProgramItemStore',
            'kasKategoriStore',
        ] as $methodName) {
            $pos = strpos($ctrl, "function {$methodName}(");
            $this->assertNotFalse($pos, "Missing controller method {$methodName}");
            $nextPos = strpos($ctrl, 'public function ', $pos + 20);
            $body = $nextPos !== false ? substr($ctrl, $pos, $nextPos - $pos) : substr($ctrl, $pos);

            $this->assertStringContainsString(
                '$this->respondStoreAction(',
                $body,
                "{$methodName} must return via \$this->respondStoreAction(...) to support Simpan dan Tambah AJAX"
            );
        }

        // Verify safe boolean parsing on kasKategoriStore and kasKategoriUpdate ('0' must not coerce to true)
        $this->assertStringNotContainsString("(bool) (\$data['is_active']", $ctrl);
        $this->assertStringNotContainsString('(bool) $request->is_active', $ctrl);
        $this->assertStringContainsString("\$request->boolean('is_active')", $ctrl);
    }
}
