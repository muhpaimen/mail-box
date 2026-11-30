@extends('layouts.app')

@section('title', 'Tulis Surat')

@section('content')

<h1>Tulis Surat</h1>


<p><a href="{{ route('mail.index') }}" class="btn"><-- Kembali</a></p>

<form action="{{ route('mail.store') }}" method="post">
<h4>Pengirim: {{ auth()->user()->email }}</h4>
<label for="subjek">Subjek</label>
<input type="text" name="subject" id="subject" value="{{ old('subject') }}">
@error('subject')
    <div class="error">{{ $message }}</div>
@enderror
<label for="body">Isi</label>
<input type="text" name="body" id="body" value="{{ old('body') }}">
@error('body')
    <div class="error">{{ $message }}</div>
@enderror

<label for="receiver">Penerima</label>
<input type="text" name="receiver" id="receiver" value="{{ old('body') }}">
@error('receiver')
    <div class="error">{{ $message }}</div>
@enderror

<button type="submit" class="btn">Kirim</button>
</form>


@endsection