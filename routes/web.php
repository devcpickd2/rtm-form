<?php

use Illuminate\Support\Facades\Route;
use Spatie\LaravelPdf\Facades\Pdf;
use App\Http\Controllers\{
    HaloController,
    ProdukController,
    SuhuController,
    DepartemenController,
    PlantController,
    SanitasiController,
    Kebersihan_ruangController,
    ProduksiController,
    GmpController,
    PremixController,
    InstitusiController,
    TimbanganController,
    ThermometerController,
    SortasiController,
    ThawingController,
    YoshinoyaController,
    SteamerController,
    ThumblingController,
    RiceController,
    NoodleController,
    CookingController,
    KontaminasiController,
    XrayController,
    MetalController,
    TahapanController,
    GramasiController,
    IqfController,
    PengemasanController,
    MesinController,
    DisposisiController,
    RepackController,
    RejectController,
    PemusnahanController,
    Verifikasi_sanitasiController,
    ReturController,
    RetainController,
    Sample_bulananController,
    Cold_storageController,
    Sample_retainController,
    SubmissionController,
    AuthController,
    UserController,
    DashboardController,
    ListPremixController,
    ListInstitusiController,
    PendukungController,
    SekunderController,
    EstafetController,
    InventarisController,
    MemoController,
    DagingController,
    Kekuatan_magnetController,
    Verifikasi_magnetController,
    SsoLoginController,
    TraceabilityController
};

// 🔹 Load helper
require_once __DIR__ . '/helpers/routeHelper.php';

// 🔹 Auth & Dashboard
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/sso/login', [SsoLoginController::class, 'login'])->name('sso.login');

Route::middleware('auth')->group(function () {
    Route::get('/pengaturan-kolom', [\App\Http\Controllers\GlobalColumnSettingController::class, 'index'])->name('global-columns.index');
    Route::get('/pengaturan-kolom/data', [\App\Http\Controllers\GlobalColumnSettingController::class, 'get'])->name('global-columns.get');
    Route::post('/pengaturan-kolom/simpan', [\App\Http\Controllers\GlobalColumnSettingController::class, 'save'])->name('global-columns.save');
    Route::get('/pengaturan-kolom/publik', [\App\Http\Controllers\GlobalColumnSettingController::class, 'publicSettings'])->name('global-columns.public');
    Route::post('/pengaturan-kolom/daftar-kolom', [\App\Http\Controllers\GlobalColumnSettingController::class, 'register'])->name('global-columns.register');
    Route::resource('user', UserController::class);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/set-produksi', [DashboardController::class, 'setProduksi'])->name('set.produksi');

    Route::get('/halo', [HaloController::class, 'index']);
});

// Letakkan di LUAR group middleware auth
Route::get('/dashboard-led', function () {
    // panggil controller yang sama dengan dashboard biasa
    return app(\App\Http\Controllers\DashboardController::class)->index(request());
})->name('dashboard.led');

Route::get('/pengemasan/export-pdf-packing', [PengemasanController::class, 'exportPdfPacking'])
    ->name('pengemasan.exportPdfPacking');

// web.php
Route::get('/thumbling/produk-by-date', [ThumblingController::class, 'getProdukByDate'])
    ->name('thumbling.produkByDate');

// Route::get('/cooking/export-pdf/{uuid}', [CookingController::class, 'exportPdf'])->name('cooking.exportPdf');


// 🔹 Register all repetitive modules
$modules = [
    'departemen' => DepartemenController::class,
    'plant' => PlantController::class,
    'produk' => ProdukController::class,
    'listpremix' => ListPremixController::class,
    'listinstitusi' => ListInstitusiController::class,
    'produksi' => ProduksiController::class,
    'pendukung' => PendukungController::class,
    'suhu' => SuhuController::class,
    'sanitasi' => SanitasiController::class,
    'kebersihan_ruang' => Kebersihan_ruangController::class,
    'gmp' => GmpController::class,
    'verifikasi_sanitasi' => Verifikasi_sanitasiController::class,
    'premix' => PremixController::class,
    'institusi' => InstitusiController::class,
    'timbangan' => TimbanganController::class,
    'thermometer' => ThermometerController::class,
    'sortasi' => SortasiController::class,
    'thawing' => ThawingController::class,
    'yoshinoya' => YoshinoyaController::class,
    'steamer' => SteamerController::class,
    'thumbling' => ThumblingController::class,
    'rice' => RiceController::class,
    'noodle' => NoodleController::class,
    'cooking' => CookingController::class,
    'kontaminasi' => KontaminasiController::class,
    'xray' => XrayController::class,
    'metal' => MetalController::class,
    'tahapan' => TahapanController::class,
    'gramasi' => GramasiController::class,
    'iqf' => IqfController::class,
    'pengemasan' => PengemasanController::class,
    'mesin' => MesinController::class,
    'disposisi' => DisposisiController::class,
    'repack' => RepackController::class,
    'reject' => RejectController::class,
    'pemusnahan' => PemusnahanController::class,
    'retur' => ReturController::class,
    'retain' => RetainController::class,
    'sample_bulanan' => Sample_bulananController::class,
    'cold_storage' => Cold_storageController::class,
    'sample_retain' => Sample_retainController::class,
    'submission' => SubmissionController::class,
    'sekunder' => SekunderController::class,
    'estafet' => EstafetController::class,
    'inventaris' => InventarisController::class,
    'memo' => MemoController::class,
    'daging' => DagingController::class,
    'kekuatan_magnet' => Kekuatan_magnetController::class,
    'verifikasi_magnet' => Verifikasi_magnetController::class
];

$recycleModules = [
    'listpremix' => ListPremixController::class,
    'listinstitusi' => ListInstitusiController::class,
    'produk' => ProdukController::class,
    'produksi' => ProduksiController::class,
    'pendukung' => PendukungController::class,
    'institusi' => InstitusiController::class,
    'premix' => PremixController::class,
    'sanitasi' => SanitasiController::class,
    'pengemasan' => PengemasanController::class,
    'iqf' => IqfController::class,
    'kontaminasi' => KontaminasiController::class,
    'cold_storage' => Cold_storageController::class,
    'reject' => RejectController::class,
    'cooking' => CookingController::class,
    'retain' => RetainController::class,
    'rice' => RiceController::class,
    'noodle' => NoodleController::class,
    'suhu' => SuhuController::class,
    'kebersihan_ruang' => Kebersihan_ruangController::class,
    'gmp' => GmpController::class,
    'timbangan' => TimbanganController::class,
    'sekunder' => SekunderController::class,
    'thumbling' => ThumblingController::class,
    'xray' => XrayController::class,
    'metal' => MetalController::class,
    'thermometer' => ThermometerController::class,
    'steamer' => SteamerController::class,
    'yoshinoya' => YoshinoyaController::class,
    'mesin' => MesinController::class,
    'tahapan' => TahapanController::class,
    'gramasi' => GramasiController::class,
    'disposisi' => DisposisiController::class,
    'repack' => RepackController::class,
    'pemusnahan' => PemusnahanController::class,
    'retur' => ReturController::class,
    'estafet' => EstafetController::class,
    'inventaris' => InventarisController::class,
    'memo' => MemoController::class,
    'daging' => DagingController::class,
    'kekuatan_magnet' => Kekuatan_magnetController::class,
    'verifikasi_magnet' => Verifikasi_magnetController::class
];

foreach ($recycleModules as $prefix => $controller) {
    registerRecycleRoutes($prefix, $controller);
}
foreach ($modules as $prefix => $controller) {
    registerFormRoutes($prefix, $controller);
}

// Master Standar Audit (khusus Admin, Manager, dan SPV QC)
Route::middleware(['auth', \App\Http\Middleware\CheckAuditStandardAccess::class])
    ->prefix('master-standar-audit')
    ->name('audit-standards.')
    ->group(function () {

        Route::get('/', [\App\Http\Controllers\AuditStandardController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\AuditStandardController::class, 'store'])->name('store');
        Route::put('/{auditStandard}', [\App\Http\Controllers\AuditStandardController::class, 'update'])->name('update');
        Route::delete('/{auditStandard}', [\App\Http\Controllers\AuditStandardController::class, 'destroy'])->name('destroy');
    });

// Traceability
Route::get('/traceability', [TraceabilityController::class, 'index'])
    ->name('traceability.index');

Route::get('/traceability/detail/{module}/{id}', [TraceabilityController::class, 'detail'])
    ->name('traceability.detail');
