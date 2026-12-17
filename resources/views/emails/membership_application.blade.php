@extends('emails.layout')

@section('title', 'Nova prijava: ' . $application->full_name)

@section('content')
    <p style="margin:0 0 4px;"><strong>Ime i prezime:</strong> {{ $application->full_name }}</p>
    <p style="margin:0 0 4px;"><strong>Imejl:</strong> <a href="mailto:{{ $application->email }}" style="color:#022F70;">{{ $application->email }}</a></p>
    @if ($application->phone)
        <p style="margin:0 0 4px;"><strong>Telefon:</strong> {{ $application->phone }}</p>
    @endif
    <p style="margin:0 0 4px;"><strong>Godine:</strong> {{ $application->age }}@if ($application->isMinor()) (maloletan/na, saglasnost roditelja: {{ $application->parental_consent ? 'da' : 'ne' }})@endif</p>
    @if ($application->city)
        <p style="margin:0 0 4px;"><strong>Grad:</strong> {{ $application->city }}</p>
    @endif
    @if (! empty($application->interests))
        <p style="margin:0 0 4px;"><strong>Interesovanja:</strong> {{ $application->interestLabels() }}</p>
    @endif
    <p style="margin:0 0 4px;"><strong>Jezik sajta:</strong> {{ strtoupper($application->locale ?? 'sr') }}</p>
    @if ($application->message)
        <div style="margin-top:20px;padding:16px 20px;background:#F5F7FB;border-left:3px solid #E8857F;border-radius:6px;white-space:pre-line;">{{ $application->message }}</div>
    @endif
    <p style="margin:24px 0 0;font-size:13px;color:#5B6475;">Prijava je sačuvana u administraciji (Prijave → Pridruži se).</p>
@endsection
