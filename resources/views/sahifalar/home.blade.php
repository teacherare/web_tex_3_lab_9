@extends('shablon.layout')
@section('asosiy_qism')
<div class="bg-light container shadow-lg px-4">
  <h2 class="text-info display-6 my-4">{{ __('Short Introduction') }}</h2>
  @if ($profile)
    @if (filled($profile->photo))
      <img src="{{ asset('storage/'.$profile->photo) }}" alt="{{ $profile->name }}" class="rounded shadow float-start me-4 mb-3 home_img" />
    @endif
    <div class="matn_soha">
      <p><b>{{ $profile->name }}</b>@if (filled($profile->translated('position'))) — {{ $profile->translated('position') }}@endif</p>
      @if (filled($profile->translated('short_intro')))
        <p style="white-space: pre-line">{{ $profile->translated('short_intro') }}</p>
      @endif

      @if (filled($profile->student_email) || filled($profile->research_email) || filled($profile->university_email))
        <p><b>{{ __('Email addresses:') }}</b><br />
          @if (filled($profile->student_email)) {{ __('For information exchange regarding students and the educational process:') }} <b>{{ $profile->student_email }}</b>;<br /> @endif
          @if (filled($profile->research_email)) {{ __('For contact regarding scientific research:') }} <b>{{ $profile->research_email }}</b>;<br /> @endif
          @if (filled($profile->university_email)) {{ __('University email address:') }} <b>{{ $profile->university_email }}</b><br /> @endif
        </p>
      @endif
    </div>
  @else
    <p>{{ __('No profile information is available yet.') }}</p>
  @endif
  <div class="clearfix"></div>
</div>
@endsection
