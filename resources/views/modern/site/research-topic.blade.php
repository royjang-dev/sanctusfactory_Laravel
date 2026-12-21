@extends('layouts.modern-subpage', ['subTitle' => $topic->title, 'sideMenu' => false])

@section('body')
<a href="{{ route('research.index') }}#area-{{ $topic->area?->id }}" class="link-arrow"><span aria-hidden="true">←</span> {{ $topic->area?->title ?? 'Research areas' }}</a>
<div class="rich mt-6 max-w-4xl">{!! $topic->content !!}</div>
@endsection
