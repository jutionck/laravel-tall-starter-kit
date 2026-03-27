<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

    <title><?php echo e(config('app.name', 'TALL Starter Kit')); ?></title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php
        $storedTheme = \App\Models\SystemSetting::where('key', 'theme_color')->value('value') ?? 'blue';
        $themeVariables = \App\Services\ThemeService::getThemeCssVariables($storedTheme);
    ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($themeVariables !== ''): ?>
        <style>
            :root {
                <?php echo $themeVariables; ?>

            }
        </style>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</head>

<body class="font-sans antialiased text-gray-900">
    <div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-primary-50 via-white to-primary-100/30">
        <div class="pointer-events-none absolute -left-20 top-10 h-56 w-56 rounded-full bg-primary-300/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 right-0 h-72 w-72 rounded-full bg-primary-200/30 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-screen w-full max-w-[1500px]">
            <aside class="relative hidden w-[44%] overflow-hidden bg-primary-900 lg:flex">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700"></div>
                <div class="absolute -left-16 -top-20 h-64 w-64 rounded-full border border-white/10"></div>
                <div class="absolute bottom-10 right-10 h-40 w-40 rounded-full border border-white/10"></div>

                <div class="relative z-10 flex h-full w-full flex-col justify-between p-12 text-white">
                    <div>
                        <div class="inline-flex items-center gap-3 rounded-xl border border-white/20 bg-white/10 px-4 py-2">
                            <div class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-lg bg-white">
                                
                            </div>
                            <span class="text-sm font-semibold tracking-wide">TALL Starter Kit</span>
                        </div>

                        <h1 class="mt-8 text-4xl font-bold leading-tight">Welcome to TALL Starter Kit</h1>
                        <p class="mt-4 max-w-md text-sm leading-relaxed text-primary-100">
                            A great starting point for your next big Laravel application.
                        </p>
                    </div>

                    <div class="space-y-3 rounded-2xl border border-white/15 bg-white/5 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-200">Keamanan Akses</p>
                        <p class="text-sm text-primary-100">Gunakan akun institusi resmi. Sistem akan mengunci sementara jika terjadi percobaan login berulang.</p>
                    </div>
                </div>
            </aside>

            <main class="flex w-full items-center justify-center p-6 sm:p-8 lg:w-[56%] lg:p-12">
                <div class="w-full max-w-xl rounded-3xl border border-gray-200/80 bg-white/95 p-6 shadow-xl shadow-primary-900/5 backdrop-blur sm:p-8">
                    <div class="mb-6 flex items-center gap-3 lg:hidden">
                        <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-primary-800">
                            
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">TALL Starter Kit</p>
                            <p class="text-xs text-gray-500">Portal Sistem Internal</p>
                        </div>
                    </div>

                    <?php echo e($slot); ?>

                </div>
            </main>
        </div>
    </div>
</body>

</html>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/layouts/guest.blade.php ENDPATH**/ ?>