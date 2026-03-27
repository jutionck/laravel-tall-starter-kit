<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'options' => [],
    'placeholder' => 'Pilih...',
    'variant' => 'compact',
    'name' => null,
    'id' => null,
    'label' => null,
    'required' => false,
    'disabled' => false,
    'loading' => false,
    'error' => null,
    'value' => null,
    'searchable' => true,
    'searchMin' => 8,
    'searchPlaceholder' => 'Cari...',
    'truncate' => true,
    'showCheckIcon' => true,
    'optionWrap' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'options' => [],
    'placeholder' => 'Pilih...',
    'variant' => 'compact',
    'name' => null,
    'id' => null,
    'label' => null,
    'required' => false,
    'disabled' => false,
    'loading' => false,
    'error' => null,
    'value' => null,
    'searchable' => true,
    'searchMin' => 8,
    'searchPlaceholder' => 'Cari...',
    'truncate' => true,
    'showCheckIcon' => true,
    'optionWrap' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $hasError = $error ?: ($name ? $errors->has($name) : false);
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $selectId = $id ?? ($name ?? 'select-' . uniqid());
    $variantClasses = [
        'compact' =>
            'bg-white min-h-[38px] py-2 pl-3 pr-10 sm:text-sm shadow-sm transition duration-150 ease-in-out hover:border-primary-300',
        'form' =>
            'bg-white min-h-[44px] py-2.5 pl-3 pr-10 sm:text-sm shadow-sm transition duration-150 ease-in-out hover:border-primary-300',
    ];

    $buttonVariantClass = $variantClasses[$variant] ?? $variantClasses['compact'];
    $buttonStateClass = $hasError
        ? 'border-red-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 text-red-900'
        : 'border-gray-300 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-700';
    $buttonDisabledClass = $disabled ? 'bg-gray-100 text-gray-500 cursor-not-allowed border-gray-200 opacity-60' : '';
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($label): ?>
    <label for="<?php echo e($selectId); ?>" class="block text-sm font-medium text-gray-700">
        <?php echo e($label); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($required): ?>
            <span class="text-red-500">*</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </label>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div x-data="{
    open: false,
    value: <?php echo e(\Illuminate\Support\Js::from($name ? old($name, $value) : $value)); ?>,
    placeholder: <?php echo \Illuminate\Support\Js::from($placeholder)->toHtml() ?>,
    highlightedIndex: -1,
    typeAhead: '',
    typeAheadTimeout: null,
    options: <?php echo e(json_encode($options)); ?>,
    searchable: <?php echo \Illuminate\Support\Js::from($searchable)->toHtml() ?>,
    searchMin: <?php echo e((int) $searchMin); ?>,
    searchPlaceholder: <?php echo \Illuminate\Support\Js::from($searchPlaceholder)->toHtml() ?>,
    searchQuery: '',
    dropUp: false,
    get selectedLabel() {
        const selected = this.options.find(opt => String(opt.value) === String(this.value));
        return selected ? selected.label : this.placeholder;
    },
    get showSearch() {
        return this.searchable && this.options.length >= this.searchMin;
    },
    get filteredOptions() {
        if (!this.showSearch || this.searchQuery.trim() === '') {
            return this.options;
        }
        const query = this.searchQuery.toLowerCase();
        return this.options.filter(opt => String(opt.label).toLowerCase().includes(query));
    },
    init() {
        this.$watch('value', () => {
            this.$dispatch('change', this.value);
            this.$el.querySelector('input[type=hidden]')?.dispatchEvent(new Event('change', { bubbles: true }));
        });
        this.$watch('searchQuery', () => {
            if (!this.open) return;
            if (this.filteredOptions.length === 0) {
                this.highlightedIndex = -1;
                return;
            }
            this.highlightedIndex = 0;
            this.scrollToHighlighted();
        });
        this.$watch('options', () => {
            if (this.value !== null && this.value !== '') {
                const stillExists = this.options.some(opt => String(opt.value) === String(this.value));
                if (!stillExists) {
                    this.value = '';
                }
            }
        });
    },
    openList() {
        if (this.open) return;

        // Check available space before opening
        this.$nextTick(() => {
            const button = this.$el.querySelector('button');
            if (!button) {
                return;
            }
            const rect = button.getBoundingClientRect();
            const searchOffset = this.showSearch ? 52 : 0;
            const dropdownHeight = Math.min((this.filteredOptions.length * 44) + searchOffset, 240 + searchOffset);
            const spaceBelow = window.innerHeight - rect.bottom;
            const spaceAbove = rect.top;

            // Drop up if not enough space below (with 16px buffer)
            this.dropUp = spaceBelow < dropdownHeight + 16 && spaceAbove > spaceBelow;
        });

        this.open = true;
        this.searchQuery = '';
        this.highlightedIndex = this.filteredOptions.findIndex(opt => String(opt.value) === String(this.value));
        if (this.filteredOptions.length === 0) {
            this.highlightedIndex = -1;
        } else if (this.highlightedIndex < 0) {
            this.highlightedIndex = 0;
        }
        this.scrollToHighlighted();
        this.$nextTick(() => this.$refs.searchInput?.focus());
    },
    closeList() {
        this.open = false;
        this.highlightedIndex = -1;
        this.typeAhead = '';
        this.searchQuery = '';
        this.dropUp = false;
    },
    highlightNext() {
        if (!this.open) return this.openList();
        const maxIndex = this.filteredOptions.length - 1;
        if (maxIndex < 0) return;
        this.highlightedIndex = this.highlightedIndex < maxIndex ? this.highlightedIndex + 1 : maxIndex;
        this.scrollToHighlighted();
    },
    highlightPrevious() {
        if (!this.open) return this.openList();
        if (this.filteredOptions.length === 0) return;
        this.highlightedIndex = this.highlightedIndex > 0 ? this.highlightedIndex - 1 : 0;
        this.scrollToHighlighted();
    },
    selectHighlighted() {
        if (this.highlightedIndex >= 0 && this.highlightedIndex < this.filteredOptions.length) {
            this.selectOption(this.filteredOptions[this.highlightedIndex]);
        }
    },
    selectOption(option) {
        this.value = option.value;
        this.closeList();
    },
    scrollToHighlighted() {
        this.$nextTick(() => {
            const list = this.$el.querySelector('[role=listbox]');
            const options = list?.querySelectorAll('[data-option]') ?? [];
            const highlighted = options[this.highlightedIndex];
            if (highlighted) highlighted.scrollIntoView({ block: 'nearest' });
        });
    },
    handleTypeAhead(key) {
        clearTimeout(this.typeAheadTimeout);
        this.typeAhead += key.toLowerCase();
        this.typeAheadTimeout = setTimeout(() => { this.typeAhead = ''; }, 400);

        const matchIndex = this.filteredOptions.findIndex(opt =>
            String(opt.label).toLowerCase().startsWith(this.typeAhead)
        );

        if (matchIndex >= 0) {
            this.highlightedIndex = matchIndex;
            this.scrollToHighlighted();
        }
    }
}" x-modelable="value" @click.away="closeList()" @keydown.escape.window="closeList()"
    class="relative <?php echo e($label ? 'mt-1.5' : ''); ?>"
    <?php echo e($attributes->whereDoesntStartWith('wire:model')->except(['options', 'placeholder', 'variant', 'class'])); ?>>
    <button @click="<?php echo e($loading || $disabled ? '' : 'open ? closeList() : openList()'); ?>"
        @keydown.enter.prevent="<?php echo e($disabled ? '' : 'open ? selectHighlighted() : openList()'); ?>"
        @keydown.space.prevent="<?php echo e($disabled ? '' : 'open ? selectHighlighted() : openList()'); ?>"
        @keydown.arrow-down.prevent="<?php echo e($disabled ? '' : 'highlightNext()'); ?>"
        @keydown.arrow-up.prevent="<?php echo e($disabled ? '' : 'highlightPrevious()'); ?>"
        @keydown.home.prevent="<?php echo e($disabled ? '' : 'highlightedIndex = 0; scrollToHighlighted()'); ?>"
        @keydown.end.prevent="<?php echo e($disabled ? '' : 'highlightedIndex = filteredOptions.length - 1; scrollToHighlighted()'); ?>"
        @keydown="if (!<?php echo e($disabled ? 'true' : 'false'); ?> && $event.key.length === 1 && !$event.ctrlKey && !$event.metaKey && !$event.altKey && !['Enter',' '].includes($event.key)) { openList(); handleTypeAhead($event.key); }"
        type="button" id="<?php echo e($selectId); ?>" <?php echo e($disabled ? 'disabled' : ''); ?>

        class="relative w-full rounded-lg border text-left focus:outline-none <?php echo e($buttonVariantClass); ?> <?php echo e($buttonStateClass); ?> <?php echo e($buttonDisabledClass); ?> <?php echo e($attributes->get('class')); ?>"
        aria-haspopup="listbox" :aria-expanded="open" aria-invalid="<?php echo e($hasError ? 'true' : 'false'); ?>"
        <?php if($hasError): ?> aria-describedby="<?php echo e($selectId); ?>-error" <?php endif; ?>
        <?php echo e($disabled ? 'aria-disabled="true"' : ''); ?>>
        <span class="block pr-7 leading-relaxed <?php echo e($truncate ? 'truncate' : 'whitespace-normal break-words'); ?>"
            :class="value !== null && value !== '' ? 'text-gray-700' : 'text-gray-400'"
            x-text="selectedLabel"></span>
        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <svg class="h-4 w-4 text-gray-400 transition-transform duration-200"
                :class="open ? 'rotate-180 text-primary-500' : ''" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
            </svg>
        </span>

        <span x-show="<?php echo e($loading ? 'true' : 'false'); ?>"
            class="absolute inset-y-0 right-8 flex items-center pointer-events-none" x-cloak>
            <svg class="animate-spin h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
        </span>
    </button>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($name): ?>
        <input type="hidden" name="<?php echo e($name); ?>" :value="value" <?php echo e($required ? 'required' : ''); ?>

            <?php echo e($disabled ? 'disabled' : ''); ?>>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div x-show="open" aria-live="polite" class="sr-only">
        <span x-text="filteredOptions.length + ' opsi tersedia'"></span>
    </div>

    <ul x-show="open" x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0 scale-95"
        :class="dropUp ? 'mb-1.5 origin-bottom-right bottom-full translate-y-1' :
            'mt-1.5 origin-top-right top-full -translate-y-1'"
        class="absolute z-[70] max-h-60 w-full max-w-full overflow-auto rounded-lg border border-gray-200 bg-white py-1.5 text-base shadow-lg ring-1 ring-primary-100/70 focus:outline-none sm:text-sm"
        x-cloak tabindex="-1" role="listbox"
        :aria-activedescendant="highlightedIndex >= 0 ? '<?php echo e($selectId); ?>-option-' + highlightedIndex : null"
        @keydown.arrow-down.prevent="highlightNext()" @keydown.arrow-up.prevent="highlightPrevious()"
        @keydown.enter.prevent="selectHighlighted()" @keydown.escape="closeList()">
        <li x-show="showSearch" role="presentation" class="sticky top-0 z-10 bg-white/95 px-2 pb-2 pt-1.5">
            <div class="relative">
                <input x-ref="searchInput" type="text" x-model="searchQuery" :placeholder="searchPlaceholder"
                    class="block w-full rounded-lg border border-gray-200 bg-white py-2 pl-3 pr-9 text-sm text-gray-700 placeholder-gray-400 shadow-sm focus:border-primary-400 focus:ring-2 focus:ring-primary-100"
                    @keydown.arrow-down.prevent="highlightNext()" @keydown.arrow-up.prevent="highlightPrevious()"
                    @keydown.enter.prevent="selectHighlighted()" @keydown.escape.stop.prevent="closeList()">
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m1.35-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </li>
        <template x-for="(option, index) in filteredOptions" :key="option.value">
            <li :id="'<?php echo e($selectId); ?>-option-' + index" @click="selectOption(option)"
                @mouseenter="highlightedIndex = index" @keydown.enter.prevent="selectHighlighted()"
                @keydown.space.prevent="selectHighlighted()"
                class="relative cursor-pointer select-none py-2.5 pl-4 text-gray-900 transition-colors <?php echo e($showCheckIcon ? 'pr-10' : 'pr-4'); ?>"
                data-option
                :class="{
                    'bg-primary-50 text-primary-700 font-medium': String(value) === String(option.value),
                    'bg-gray-50': highlightedIndex === index && String(value) !== String(option.value),
                    'font-normal': String(value) !== String(option.value)
                }"
                role="option" :aria-selected="String(value) === String(option.value)">
                <span class="block" x-text="option.label" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'truncate' => !$optionWrap,
                    'whitespace-normal break-words leading-snug' => $optionWrap,
                ]); ?>"></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCheckIcon): ?>
                    <span x-show="String(value) === String(option.value)"
                        class="absolute inset-y-0 right-0 flex items-center pr-4 text-primary-600">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </li>
        </template>

        <template x-if="filteredOptions.length === 0">
            <li class="relative cursor-default select-none py-8 px-4 text-gray-500 text-center text-sm"
                role="option">
                <svg class="mx-auto h-10 w-10 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p>Tidak ada data</p>
            </li>
        </template>
    </ul>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($name): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-2 text-sm text-red-600" id="<?php echo e($selectId); ?>-error"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php elseif($errorMessage): ?>
        <p class="mt-2 text-sm text-red-600" id="<?php echo e($selectId); ?>-error"><?php echo e($errorMessage); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /Users/jutioncandrakirana/Documents/MIPDEVP/PHP-PROJECT/laravel-tall-starter-kit/resources/views/components/ui/select.blade.php ENDPATH**/ ?>