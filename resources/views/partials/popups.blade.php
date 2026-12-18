{{-- Port of bbs/newwin.inc.php: layer popups with "don't show again for N hours". Shown on the home page only. --}}
@if ($showPopups ?? false)
@php
	$popups = \App\Models\Popup::query()
		->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
		->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
		->get();
@endphp
@foreach ($popups as $popup)
	@continue(isset($_COOKIE['hd_pops_'.$popup->id]))
	<div id="hd_pops_{{ $popup->id }}" class="hd_pops" style="position:absolute;z-index:1000;top:{{ $popup->top }}px;left:{{ $popup->left }}px;background:#fff;border:1px solid #ddd">
		<div class="hd_pops_con" style="width:{{ $popup->width }}px;height:{{ $popup->height }}px;overflow:auto">{!! $popup->content !!}</div>
		<div class="hd_pops_footer" style="display:flex;justify-content:space-between;background:#000;color:#fff;padding:5px 10px">
			<button class="hd_pops_reject" type="button" style="background:none;border:0;color:#fff;cursor:pointer" onclick="document.cookie='hd_pops_{{ $popup->id }}=1; max-age={{ max(1, $popup->hide_hours) * 3600 }}; path=/'; this.closest('.hd_pops').remove();"><strong>{{ $popup->hide_hours }}</strong>시간 동안 다시 열람하지 않습니다.</button>
			<button class="hd_pops_close" type="button" style="background:none;border:0;color:#fff;cursor:pointer" onclick="this.closest('.hd_pops').remove();">닫기 <i class="fa fa-times"></i></button>
		</div>
	</div>
@endforeach
@endif
