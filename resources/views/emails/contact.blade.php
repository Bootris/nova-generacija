@extends('emails.layout')

@section('title', 'Nova poruka sa sajta')

@section('content')
    <p style="margin:0 0 4px;"><strong>Ime:</strong> {{ $contactMessage->name }}</p>
    <p style="margin:0 0 4px;"><strong>Imejl:</strong> <a href="mailto:{{ $contactMessage->email }}" style="color:#022F70;">{{ $contactMessage->email }}</a></p>
    @if ($contactMessage->phone)
        <p style="margin:0 0 4px;"><strong>Telefon:</strong> {{ $contactMessage->phone }}</p>
    @endif
    @if ($contactMessage->subject)
        <p style="margin:0 0 4px;"><strong>Tema:</strong> {{ $contactMessage->subject }}</p>
    @endif
    <div style="margin-top:20px;padding:16px 20px;background:#F5F7FB;border-left:3px solid #E8857F;border-radius:6px;white-space:pre-line;">{{ $contactMessage->message }}</div>
    <p style="margin:24px 0 0;font-size:13px;color:#5B6475;">Poruka je sačuvana i u administraciji (Prijave → Poruke sa sajta).</p>
@endsection
