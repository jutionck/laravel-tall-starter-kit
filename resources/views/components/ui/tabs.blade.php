@props([
    'default' => 'tab-1',
    'hash' => false,
])

<div
    x-data="{
        activeTab: '{{ $default }}',
        tabs: [],
        useHash: {{ $hash ? 'true' : 'false' }},

        setTab(tabId) {
            this.activeTab = tabId;
            if (this.useHash && window.location.hash !== '#' + tabId) {
                history.replaceState(null, null, '#' + tabId);
            }
        },

        init() {
            const self = this;

            this.$nextTick(() => {
                this.$el.querySelectorAll('[data-tab-id]').forEach(el => {
                    const tabId = el.getAttribute('data-tab-id');
                    if (tabId && !this.tabs.includes(tabId)) {
                        this.tabs.push(tabId);
                    }
                });

                if (this.useHash) {
                    const hash = window.location.hash.slice(1);
                    if (hash && this.tabs.includes(hash)) {
                        this.activeTab = hash;
                    }

                    window.addEventListener('hashchange', () => {
                        const hash = window.location.hash.slice(1);
                        if (hash && self.tabs.includes(hash)) {
                            self.activeTab = hash;
                        }
                    });
                }

                const firstError = document.querySelector('[id$="-error"]');
                if (firstError) {
                    const errorTab = firstError.closest('[data-tab-content]');
                    if (errorTab) {
                        const tabId = errorTab.getAttribute('data-tab-content');
                        if (tabId) {
                            this.activeTab = tabId;
                        }
                    }
                }
            });
        }
    }"
    {{ $attributes->merge(['class' => 'tabs-container']) }}
>
    <div class="border-b border-gray-200">
        <nav class="overflow-x-auto -mb-px">
            <div class="flex space-x-0 min-w-max">
                {{ $buttons }}
            </div>
        </nav>
    </div>

    <div>
        {{ $slot }}
    </div>
</div>
