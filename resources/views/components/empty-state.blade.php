@props(['title' => 'Nothing here yet', 'message' => 'Try adjusting your filters or browse our trending collections.', 'actionText' => 'Browse Shop', 'actionUrl' => '/shop'])

<div class="nova-card p-10 text-center max-w-lg mx-auto my-8">
    <div class="w-16 h-16 rounded-2xl bg-[#6C4CF1]/10 text-[#6C4CF1] flex items-center justify-center mx-auto mb-4">
        <i data-lucide="sparkles" class="w-8 h-8"></i>
    </div>
    <h3 class="text-xl font-bold text-[#202334] mb-2">{{ $title }}</h3>
    <p class="text-sm text-slate-500 mb-6">{{ $message }}</p>
    <a href="{{ $actionUrl }}" class="nova-btn-primary">
        {{ $actionText }}
    </a>
</div>
