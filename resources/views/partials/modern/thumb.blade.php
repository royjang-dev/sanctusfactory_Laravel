{{-- Post thumbnail with a branded placeholder when there's no image or it fails to load. Needs a "relative" parent. --}}
<div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-mist to-slate-200">
	<img src="{{ upload_url(setting('logo')['theme1'] ?? null) }}" alt="" class="h-10 w-auto opacity-30 grayscale" onerror="this.remove()">
</div>
@if ($url)
<img src="{{ $url }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" onerror="this.remove()">
@endif
