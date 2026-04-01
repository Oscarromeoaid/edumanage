@if (session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100">
        {{ session('success') }}
    </div>
@endif
