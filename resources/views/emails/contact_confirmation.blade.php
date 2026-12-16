@extends('emails.layout')

@section('title', __('site.mail.contact_subject'))

@section('content')
    <p style="margin:0;">{{ __('site.mail.contact_hello', ['name' => $contactMessage->name]) }}</p>
    <p style="margin:16px 0 0;">{{ __('site.mail.contact_body') }}</p>
    <div style="margin-top:20px;padding:16px 20px;background:#F5F7FB;border-left:3px solid #E8857F;border-radius:6px;white-space:pre-line;">{{ $contactMessage->message }}</div>
    <p style="margin:24px 0 0;">{{ __('site.mail.signature') }}</p>
@endsection
