<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-orange-100 text-orange-500 rounded-lg">
                    <!-- Monitor Icon -->
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-2xl text-primary-800 leading-tight">
                        Dashboard
                    </h2>
                    <p class="text-sm text-gray-500">Administrator SIMP2M</p>
                </div>
            </div>
            <div class="text-right hidden sm:block">
                <p class="text-sm font-medium text-gray-500">Administrator</p>
                <p class="text-sm font-medium text-gray-400">Dashboard</p>
                <p class="text-sm font-medium text-gray-300">SIMP2M</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Table Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-2">Welcome!</h3>
                    <p class="text-gray-500">You're logged in to the TALL Starter Kit dashboard. This is a clean slate to start building your next great application.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
