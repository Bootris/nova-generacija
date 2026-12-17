@extends('emails.layout')

@section('title', __('site.mail.join_subject'))

@section('content')
    <p style="margin:0;">{{ __('site.mail.join_hello', ['name' => \Illuminate\Support\Str::before($application->full_name, ' ')]) }}</p>
    <p style="margin:16px 0 0;">{{ __('site.mail.join_body') }}</p>
    @if (! empty($application->interests))
        <p style="margin:16px 0 4px;">{{ __('site.mail.join_summary') }}</p>
        <ul style="margin:0;padding-left:20px;">
            @foreach ($application->interests as $interest)
                <li>{{ __('site.join.interest_options.' . $interest) }}</li>
            @endforeach
        </ul>
    @endif
    <p style="margin:24px 0 0;">{{ __('site.mail.signature') }}</p>
@endsection
