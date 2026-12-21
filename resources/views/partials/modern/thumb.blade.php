{{--
	Post thumbnail that never crops or zooms the picture: the whole image is shown
	(object-contain) over a soft blurred copy of itself, so posters, logos and
	group photos all keep their original framing. The lab-logo placeholder only
	appears when there is no image or it fails to load. Needs a "relative" parent.
	Pass 'fit' => 'cover' for images that are meant to fill the box (video frames), and 'trim' => true to
	cut off plain white/black bars baked into the picture (see modern.js).
--}}
@php($fit = $fit ?? 'contain')
<div class="thumb absolute inset-0 bg-white" data-thumb @unless ($url) data-empty @endunless>
	@if ($url)
		@if ($fit === 'contain')
		<img src="{{ $url }}" alt="" aria-hidden="true" class="thumb-img absolute inset-0 h-full w-full scale-110 object-cover opacity-40 blur-xl" loading="lazy">
		@endif
		<img src="{{ $url }}" alt="{{ $alt ?? '' }}" @if (! empty($trim)) data-trim @endif class="thumb-img absolute inset-0 h-full w-full {{ $fit === 'cover' ? 'object-cover' : 'object-contain p-1' }} transition duration-500 group-hover:scale-[1.03]" loading="lazy" onerror="this.closest('[data-thumb]').setAttribute('data-empty','')">
	@endif
	<div class="thumb-ph absolute inset-0 items-center justify-center bg-gradient-to-br from-mist to-slate-200">
		<img src="{{ upload_url(setting('logo')['theme1'] ?? null) }}" alt="" class="h-10 w-auto opacity-30 grayscale" onerror="this.remove()">
	</div>
</div>
