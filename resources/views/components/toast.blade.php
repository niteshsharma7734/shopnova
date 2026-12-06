<div
    x-data="{ toasts: [] }"
    @nova-toast.window="const id = Date.now(); toasts.push({ id, ...$event.detail }); setTimeout(() => toasts = toasts.filter(t => t.id !== id), 3600)"
    class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            :class="toast.type === 'error' ? 'bg-[#FF6B6B] text-white' : 'bg-[#202334] text-white'"
            class="px-4 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2.5 border border-white/10"
        >
            <span class="w-2 h-2 rounded-full" :class="toast.type === 'error' ? 'bg-white' : 'bg-[#27C99A]'"></span>
            <span x-text="toast.message"></span>
        </div>
    </template>
</div>
