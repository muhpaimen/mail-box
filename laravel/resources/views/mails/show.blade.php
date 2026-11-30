@extends('layouts.app')

@section('title', 'Baca Surat')

@section('content')

<a href="{{ route('mail.index') }}" class="btn">Kembali</a>
<hr>
<h1>{{ $mail->subject }}</h1>
<h4>Dari: {{ $mail->sender }}</h4>
<hr>

<p>{{ $mail->body }}</p>

@endsection