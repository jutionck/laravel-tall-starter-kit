<?php

use App\Http\Controllers\Auth\RoleSwitchController;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboard;
use App\Http\Controllers\Operator\AnnouncementController as OperatorAnnouncement;
use App\Http\Controllers\Operator\AnnouncementAttachmentController as OperatorAnnouncementAttachment;
use App\Http\Controllers\Operator\AuditLogController as OperatorAuditLog;
use App\Http\Controllers\Operator\SettingController as OperatorSetting;
use App\Http\Controllers\Operator\Master\AccountController as OperatorAccount;
use App\Http\Controllers\Operator\Master\RoleController as OperatorRole;
use App\Http\Controllers\Operator\Master\PermissionController as OperatorPermission;
use App\Http\Controllers\Operator\Master\MenuController as OperatorMenu;
use App\Http\Controllers\Operator\Master\UserRoleController as OperatorUserRole;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    $activeRole = $user->resolveActiveRole(session('active_role'));
    if ($activeRole !== null) {
        session(['active_role' => $activeRole]);

        $dashboardRoute = $user->dashboardRouteForRole($activeRole);
        if ($dashboardRoute !== null) {
            return redirect()->route($dashboardRoute);
        }
    }

    return redirect()->route('profile.edit');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware(['role:operator'])->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', [OperatorDashboard::class, 'index'])->middleware('permission:operator.dashboard.view')->name('dashboard');
        Route::get('/pengaturan-sistem', [OperatorSetting::class, 'index'])
            ->middleware('permission:operator.dashboard.view')
            ->name('settings.index');
        Route::get('/audit-log', [OperatorAuditLog::class, 'index'])
            ->middleware('permission:operator.dashboard.view')
            ->name('audit-logs.index');
        Route::put('/pengaturan-sistem', [OperatorSetting::class, 'update'])
            ->middleware('permission:operator.dashboard.view')
            ->name('settings.update');
        Route::post('/pengaturan-sistem/backup-db', [OperatorSetting::class, 'backupDatabase'])
            ->middleware('permission:operator.dashboard.view')
            ->name('settings.backup-db');
        Route::post('/pengaturan-sistem/restore-db', [OperatorSetting::class, 'restoreDatabase'])
            ->middleware('permission:operator.dashboard.view')
            ->name('settings.restore-db');
        Route::post('/pengaturan-sistem/restore-db/start', [OperatorSetting::class, 'startRestoreDatabase'])
            ->middleware('permission:operator.dashboard.view')
            ->name('settings.restore-db.start');
        Route::get('/pengaturan-sistem/restore-db/status/{token}', [OperatorSetting::class, 'restoreDatabaseStatus'])
            ->middleware('permission:operator.dashboard.view')
            ->name('settings.restore-db.status');
        Route::get('/pengaturan-sistem/backup-db/{filename}', [OperatorSetting::class, 'downloadBackup'])
            ->middleware('permission:operator.dashboard.view')
            ->where('filename', '.*')
            ->name('settings.download-backup-db');

        Route::resource('akun-pengguna', OperatorAccount::class)
            ->except(['show'])
            ->names('accounts')
            ->parameters(['akun-pengguna' => 'account'])
            ->middleware('permission:operator.accounts.manage');

        Route::get('role-pengguna', [OperatorUserRole::class, 'index'])->middleware('permission:operator.user-roles.manage')->name('user-roles.index');
        Route::get('role-pengguna/{user}/edit', [OperatorUserRole::class, 'edit'])->middleware('permission:operator.user-roles.manage')->name('user-roles.edit');
        Route::put('role-pengguna/{user}', [OperatorUserRole::class, 'update'])->middleware('permission:operator.user-roles.manage')->name('user-roles.update');

        Route::resource('roles', OperatorRole::class)->except(['show'])->middleware('permission:operator.roles.manage');
        Route::resource('permissions', OperatorPermission::class)->except(['show'])->middleware('permission:operator.permissions.manage');
        Route::resource('menus', OperatorMenu::class)->except(['show'])->middleware('permission:operator.menus.manage');

        Route::resource('pengumuman-terkini', OperatorAnnouncement::class)
            ->names('announcements')
            ->parameters(['pengumuman-terkini' => 'pengumuman_terkini'])
            ->middleware('permission:operator.announcements.manage');

        Route::prefix('pengumuman-terkini/{pengumuman_terkini}/lampiran')
            ->middleware('permission:operator.announcements.manage')
            ->name('announcements.attachments.')
            ->group(function () {
                Route::get('/', [OperatorAnnouncementAttachment::class, 'index'])->name('index');
                Route::post('/', [OperatorAnnouncementAttachment::class, 'store'])->name('store');
                Route::get('/{attachment}/edit', [OperatorAnnouncementAttachment::class, 'edit'])->name('edit');
                Route::put('/{attachment}', [OperatorAnnouncementAttachment::class, 'update'])->name('update');
                Route::get('/{attachment}/download', [OperatorAnnouncementAttachment::class, 'download'])->name('download');
                Route::delete('/{attachment}', [OperatorAnnouncementAttachment::class, 'destroy'])->name('destroy');
            });
    });
});

Route::post('/ganti-role', RoleSwitchController::class)->middleware(['auth', 'verified'])->name('role.switch');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
