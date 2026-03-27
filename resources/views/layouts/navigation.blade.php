@php
    $navigationMenus = \App\Models\NavigationMenu::whereNull('parent_id')
        ->with(['children' => function($q) {
            $q->where('is_active', true)->orderBy('order');
        }])
        ->where('is_active', true)
        ->orderBy('order')
        ->get();
@endphp

<div x-data="{ activeMenu: '{{ request()->segment(2) ?? '' }}' }" class="pb-8 space-y-6" :class="sidebarOpen ? 'px-3' : 'px-2 items-center'">
    <div>
        <h3 x-show="sidebarOpen"
            class="px-3 text-xs font-semibold text-primary-200 uppercase tracking-wider mb-2 transition-opacity duration-300">
            Main Menu</h3>
        <div x-show="!sidebarOpen" class="border-t border-primary-600 mx-3 mb-2"></div>

        <div class="space-y-1">
            @foreach($navigationMenus as $menu)
                @if(!$menu->permission_name || auth()->user()->can($menu->permission_name))
                    @if($menu->children->isEmpty())
                        <!-- Single Level Menu -->
                        @php
                            $isActive = false;
                            if ($menu->route) {
                                $isActive = request()->routeIs($menu->route);
                                if (str_ends_with($menu->route, '.index')) {
                                    $baseRoute = substr($menu->route, 0, -6);
                                    $isActive = $isActive || request()->routeIs($baseRoute . '.*');
                                }
                            }
                        @endphp
                        <a href="{{ $menu->route ? route($menu->route) : '#' }}" :title="!sidebarOpen ? '{{ $menu->name }}' : ''"
                            class="group flex items-center py-2 text-sm font-medium rounded-md {{ $isActive ? 'bg-primary-600 text-white' : 'text-primary-100 hover:bg-primary-600 hover:text-white' }} transition-all duration-200"
                            :class="sidebarOpen ? 'px-3' : 'justify-center mx-1'">
                            @if($menu->icon)
                                <div :class="sidebarOpen ? 'mr-3' : 'mr-0'" class="h-5 w-5 flex-shrink-0 {{ $isActive ? 'text-white' : 'text-primary-300 group-hover:text-white' }} transition-colors [&>svg]:w-5 [&>svg]:h-5">
                                    {!! rtrim(str_replace('<svg', '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"', $menu->icon)) !!}
                                </div>
                            @endif
                            <span x-show="sidebarOpen" class="truncate">{{ $menu->name }}</span>
                        </a>
                    @else
                        <!-- Parent with Submenus -->
                        @php
                            // Check if any child route is active to keep parent menu open automatically
                            $isActiveParent = false;
                            foreach($menu->children as $child) {
                                if($child->route) {
                                    $cActive = request()->routeIs($child->route);
                                    if (str_ends_with($child->route, '.index')) {
                                        $baseRoute = substr($child->route, 0, -6);
                                        $cActive = $cActive || request()->routeIs($baseRoute . '.*');
                                    }
                                    if ($cActive) {
                                        $isActiveParent = true;
                                        break;
                                    }
                                }
                            }
                        @endphp
                        
                        <div class="space-y-1 mt-1 relative" x-data="{ localActive: {{ $isActiveParent ? 'true' : 'false' }} }">
                            <button
                                @click="sidebarOpen ? (localActive = !localActive) : sidebarOpen = true"
                                :title="!sidebarOpen ? '{{ $menu->name }}' : ''"
                                class="w-full group flex items-center py-2 text-sm font-medium text-primary-100 hover:bg-primary-600 hover:text-white rounded-md transition-all duration-200 focus:outline-none"
                                :class="sidebarOpen ? 'justify-between px-3' : 'justify-center mx-1'">
                                <div class="flex items-center">
                                    @if($menu->icon)
                                        <div :class="sidebarOpen ? 'mr-3' : 'mr-0'" class="h-5 w-5 flex-shrink-0 text-primary-300 group-hover:text-white transition-colors [&>svg]:w-5 [&>svg]:h-5">
                                            {!! rtrim(str_replace('<svg', '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor"', $menu->icon)) !!}
                                        </div>
                                    @endif
                                    <span x-show="sidebarOpen" class="truncate">{{ $menu->name }}</span>
                                </div>
                                <svg x-show="sidebarOpen" :class="{ 'rotate-90': localActive }"
                                    class="h-4 w-4 text-primary-300 group-hover:text-white transition-transform duration-200"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="sidebarOpen && localActive" x-transition class="space-y-1" x-cloak>
                                @foreach($menu->children as $child)
                                    @if(!$child->permission_name || auth()->user()->can($child->permission_name))
                                        @php
                                            $isActiveChild = false;
                                            if ($child->route) {
                                                $isActiveChild = request()->routeIs($child->route);
                                                if (str_ends_with($child->route, '.index')) {
                                                    $baseRoute = substr($child->route, 0, -6);
                                                    $isActiveChild = $isActiveChild || request()->routeIs($baseRoute . '.*');
                                                }
                                            }
                                        @endphp
                                        <a href="{{ $child->route ? route($child->route) : '#' }}"
                                            class="group flex items-center pl-11 pr-3 py-2 text-sm font-medium {{ $isActiveChild ? 'text-white bg-primary-600' : 'text-primary-100 hover:text-white hover:bg-primary-600' }} rounded-md transition-all duration-200">
                                            <span class="truncate">{{ $child->name }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            @endforeach
        </div>
    </div>
</div>
