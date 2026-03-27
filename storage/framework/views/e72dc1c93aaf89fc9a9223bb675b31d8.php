<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">
    <title><?php echo $__env->yieldContent('title'); ?> - TALL Starter Kit</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body
    class="bg-gray-50 flex items-center justify-center min-h-screen p-4 sm:p-6 lg:p-8 font-sans antialiased text-gray-900">
    <div class="max-w-2xl w-full text-center flex flex-col items-center">
        <!-- Logo -->
        <div class="mb-8 flex justify-center">
            <div
                class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center border border-gray-100 transform hover:scale-105 transition-transform duration-300">
                <img src="<?php echo e(asset('favicon.png')); ?>" alt="TALL Starter Kit" class="w-10 h-10 object-contain">
            </div>
        </div>

        <div
            class="w-full bg-white rounded-3xl p-8 sm:p-12 shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-gray-900/5 relative overflow-hidden">
            <!-- Decorative background elements -->
            <div class="absolute -top-32 -right-32 w-64 h-64 bg-primary-50 rounded-full blur-3xl opacity-60"></div>
            <div class="absolute -bottom-32 -left-32 w-64 h-64 bg-blue-50 rounded-full blur-3xl opacity-60"></div>

            <div class="relative z-10">
                <div
                    class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-red-50 text-red-600 font-semibold text-sm mb-6 border border-red-100 tracking-wide">
                    Kesalahan <?php echo $__env->yieldContent('code'); ?>
                </div>

                <h1
                    class="text-7xl sm:text-9xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-gray-800 to-gray-500 tracking-tighter mb-4 drop-shadow-sm select-none">
                    <?php echo $__env->yieldContent('code'); ?>
                </h1>

                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 tracking-tight">
                    <?php echo $__env->yieldContent('message'); ?>
                </h2>

                <p class="text-gray-500 mb-10 max-w-md mx-auto leading-relaxed">
                    <?php echo $__env->yieldContent('description', 'Maaf, terjadi kesalahan pada halaman yang Anda cari atau Anda tidak memiliki akses.'); ?>
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="<?php echo e(url()->previous()); ?>"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-white text-gray-700 font-semibold border border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-2 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </a>

                    <a href="<?php echo e(url('/')); ?>"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-primary-600 text-white font-semibold hover:bg-primary-700 shadow-lg shadow-primary-600/30 hover:shadow-primary-600/40 transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Halaman Beranda
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-8 text-sm text-gray-400 font-medium tracking-wide">
            &copy; <?php echo e(date('Y')); ?> TALL Starter Kit Politeknik Negeri Lampung
        </div>
    </div>
</body>

</html>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/errors/layout.blade.php ENDPATH**/ ?>