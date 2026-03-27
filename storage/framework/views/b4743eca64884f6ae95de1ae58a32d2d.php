<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php
        $defaultSiteTitle = 'TALL Starter Kit.';
        $pageTitle = trim((string) $__env->yieldContent('title'));

        if ($pageTitle === '' && isset($title)) {
            $pageTitle = trim((string) $title);
        }

        if ($pageTitle === '') {
            $routeName = request()->route()?->getName();

            if (is_string($routeName) && $routeName !== '') {
                $routeTitleMap = [
                    'operator.dashboard' => 'Dashboard',
                    'operator.accounts.*' => 'Akun Pengguna',
                    'operator.user-roles.*' => 'Role Pengguna',
                    'operator.announcements.attachments.*' => 'Lampiran Pengumuman',
                    'operator.announcements.*' => 'Pengumuman Terkini',
                    'operator.settings.*' => 'Pengaturan Sistem',
                    'operator.audit-logs.*' => 'Audit Log',
                    'profile.edit' => 'Profil',
                ];

                foreach ($routeTitleMap as $pattern => $titleLabel) {
                    if (\Illuminate\Support\Str::is($pattern, $routeName)) {
                        $pageTitle = $titleLabel;
                        break;
                    }
                }

                if ($pageTitle === '') {
                    $segments = explode('.', $routeName);
                    $pageKey = end($segments) ?: '';

                    if (in_array($pageKey, ['index', 'create', 'edit', 'show', 'store', 'update', 'destroy'], true)) {
                        $pageKey = $segments[count($segments) - 2] ?? $pageKey;
                    }

                    $pageTitle = (string) str($pageKey)
                        ->replace(['-', '_'], ' ')
                        ->title();
                }
            }
        }

        $browserTitle = $pageTitle !== '' ? $pageTitle . ' - ' . $defaultSiteTitle : $defaultSiteTitle;

        $authUser = auth()->user();
        $availableRoleContexts = [];
        $activeRole = null;

        if ($authUser) {
            $availableRoleContexts = $authUser->availableRoleContexts();
            $activeRole = $authUser->resolveActiveRole(session('active_role'));
        }

        $storedTheme = \App\Models\SystemSetting::where('key', 'theme_color')->value('value') ?? 'blue';
        $themeVariables = \App\Services\ThemeService::getThemeCssVariables($storedTheme);
    ?>
    <title><?php echo e($browserTitle); ?></title>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($themeVariables !== ''): ?>
        <style>
            :root {
                <?php echo $themeVariables; ?>

            }
        </style>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</head>

<body class="bg-background antialiased">
    <div x-data="{
        sidebarOpen: true,
        mobileSidebarOpen: false,
        init() {
            const savedSidebarState = window.localStorage.getItem('layout.sidebar.open');
            if (savedSidebarState !== null) {
                this.sidebarOpen = savedSidebarState === '1';
            }
    
            this.$watch('sidebarOpen', (value) => {
                window.localStorage.setItem('layout.sidebar.open', value ? '1' : '0');
            });
        }
    }" class="flex h-screen overflow-hidden">

        
        <div x-show="mobileSidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80 z-40 md:hidden"
            @click="mobileSidebarOpen = false" x-cloak aria-hidden="true"></div>

        
        <div x-show="mobileSidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 flex flex-col w-64 max-w-xs bg-gradient-to-b from-sidebar-bg via-primary-800 to-sidebar-active text-white z-50 md:hidden shadow-xl"
            x-cloak>

            
            <div
                class="flex items-center justify-between h-16 px-4 shrink-0 border-b border-white/10 bg-black/10 backdrop-blur-sm">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-8 h-8 shrink-0 overflow-hidden bg-white rounded-lg flex items-center justify-center shadow-sm">
                        
                    </div>
                    <span class="text-white font-bold text-xl tracking-wide whitespace-nowrap">TALL Starter Kit</span>
                </div>
                <button type="button" @click="mobileSidebarOpen = false"
                    class="text-primary-200 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white rounded-md p-1">
                    <span class="sr-only">Tutup sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            
            <div class="flex-1 overflow-y-auto no-scrollbar py-4" x-data="{ sidebarOpen: true }">
                <!-- Force sidebarOpen true for mobile menu items to show text -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($authUser): ?>
                    <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php else: ?>
                    <?php echo $__env->yieldContent('sidebar'); ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <aside
            class="relative z-20 hidden md:flex flex-col flex-shrink-0 transition-all duration-300 ease-in-out bg-gradient-to-b from-sidebar-bg via-primary-800 to-sidebar-active text-white border-r border-white/10 shadow-xl"
            :class="sidebarOpen ? 'w-64' : 'w-20'">

            <!-- Collapse/Expand Toggle Button (Floating on Edge) -->
            <button @click="sidebarOpen = !sidebarOpen" title="Toggle Sidebar"
                class="absolute -right-3.5 top-20 flex items-center justify-center w-7 h-7 bg-white rounded-full border border-gray-200 shadow-sm text-gray-500 hover:text-primary-600 focus:outline-none transition-colors z-50">
                <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': !sidebarOpen }"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            
            <div
                class="flex items-center justify-between h-16 px-4 transition-all duration-300 relative border-b border-white/10 bg-black/10 backdrop-blur-sm">
                <div class="flex items-center space-x-3 overflow-hidden">
                    <div
                        class="w-8 h-8 shrink-0 overflow-hidden bg-white rounded-lg flex items-center justify-center shadow-sm">
                        
                    </div>
                    <span x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-x-4"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        class="text-white font-bold text-xl tracking-wide whitespace-nowrap">TALL Starter Kit</span>
                </div>

            </div>

            
            <div class="flex-1 flex flex-col overflow-y-auto no-scrollbar scroll-smooth">
                <nav class="flex-1 py-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($authUser): ?>
                        <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php else: ?>
                        <?php echo $__env->yieldContent('sidebar'); ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </nav>
            </div>

        </aside>

        
        <div class="flex flex-col w-0 flex-1 overflow-hidden transition-all duration-300 ease-in-out">
            
            <header
                class="relative flex items-center justify-between h-16 bg-white shadow-sm px-4 sm:px-6 lg:px-8 z-10 w-full shrink-0">
                <div class="flex items-center">
                    <!-- Mobile Hamburger -->
                    <button type="button" @click="mobileSidebarOpen = true"
                        class="md:hidden p-2 -ml-2 mr-2 text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-600 rounded-md">
                        <span class="sr-only">Buka sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <!-- Logo for Mobile Header -->
                    <div class="md:hidden flex items-center gap-2">
                        
                        <span class="text-lg font-bold text-gray-900 tracking-tight">TALL Starter Kit</span>
                    </div>
                </div>

                <div class="flex items-center space-x-6 ml-auto">
                    <span
                        class="text-sm text-gray-500 hidden sm:block"><?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?></span>

                    <!-- Separator -->
                    <div class="hidden sm:block h-6 w-px bg-gray-200" aria-hidden="true"></div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($authUser): ?>
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center space-x-3 focus:outline-none hover:bg-gray-50 p-1.5 rounded-lg transition-colors">
                                <div class="hidden md:flex flex-col text-right">
                                    <span
                                        class="text-sm font-semibold text-gray-800 leading-tight"><?php echo e($authUser->name); ?></span>
                                    <span
                                        class="text-xs font-medium text-gray-500 leading-tight"><?php echo e($authUser->roleLabel($activeRole)); ?></span>
                                </div>
                                <div
                                    class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center shrink-0 border border-primary-200">
                                    <span
                                        class="text-primary-700 font-bold text-sm"><?php echo e(strtoupper(substr($authUser->name, 0, 1))); ?></span>
                                </div>
                                <svg class="h-4 w-4 text-gray-400 hidden sm:block" :class="{ 'rotate-180': open }"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-64 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50 origin-top-right dropdown-menu"
                                x-cloak>

                                <!-- Profile -->
                                <a href="<?php echo e(route('profile.edit') ?? '#'); ?>"
                                    class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600 transition-colors">
                                    <svg class="h-4 w-4 mr-2 text-gray-400 group-hover:text-primary-600"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Profil Saya
                                </a>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($availableRoleContexts) > 1): ?>
                                    <div
                                        class="px-4 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                                        Ganti Role
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $availableRoleContexts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleName => $roleContext): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <form method="POST" action="<?php echo e(route('role.switch')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="role" value="<?php echo e($roleName); ?>">
                                            <button type="submit" <?php if($roleName === $activeRole): echo 'disabled'; endif; ?>
                                                class="w-full flex items-center justify-between px-4 py-2 text-sm transition-colors <?php echo e($roleName === $activeRole ? 'bg-primary-50 text-primary-700 cursor-not-allowed' : 'text-gray-700 hover:bg-gray-100 hover:text-primary-600'); ?>">
                                                <span><?php echo e($roleContext['label']); ?></span>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($roleName === $activeRole): ?>
                                                    <span
                                                        class="text-[11px] font-semibold uppercase tracking-wide">Aktif</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </button>
                                        </form>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="border-t border-gray-100 my-1"></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Settings -->
                                <a href="#"
                                    class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary-600 transition-colors">
                                    <svg class="h-4 w-4 mr-2 text-gray-400 group-hover:text-primary-600"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Pengaturan
                                </a>

                                <div class="border-t border-gray-100 my-1"></div>

                                <!-- Logout -->
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        <svg class="h-4 w-4 mr-2 text-red-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </header>

            
            <main class="flex-1 relative overflow-y-auto focus:outline-none">
                <div class="py-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($header)): ?>
                            <header class="mb-4">
                                <?php echo e($header); ?>

                            </header>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php echo e($slot ?? ''); ?>

                        <?php echo $__env->yieldContent('content'); ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scriptConfig(); ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const successMessage = <?php echo json_encode((string) session('success'), 15, 512) ?>;
                if (!successMessage) {
                    return;
                }

                const selectors = [
                    '.mb-4.rounded-xl.border.border-green-200.bg-green-50',
                    '.mb-4.rounded-lg.border.border-green-200.bg-green-50',
                    '.mb-4.border-l-4.border-green-400.bg-green-50',
                ];

                const candidates = selectors
                    .flatMap((selector) => Array.from(document.querySelectorAll(selector)))
                    .filter((element, index, all) => all.indexOf(element) === index);

                const targets = candidates.filter((element) => {
                    const text = (element.textContent || '').replace(/\s+/g, ' ').trim();
                    return text.includes(successMessage);
                });

                targets.forEach((element, index) => {
                    element.style.transition = 'opacity 350ms ease, transform 350ms ease';

                    const fadeDelay = 4000 + (index * 120);
                    const hideDelay = fadeDelay + 380;

                    window.setTimeout(() => {
                        element.style.opacity = '0';
                        element.style.transform = 'translateY(-6px)';
                    }, fadeDelay);

                    window.setTimeout(() => {
                        element.style.display = 'none';
                    }, hideDelay);
                });
            });
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/layouts/app.blade.php ENDPATH**/ ?>