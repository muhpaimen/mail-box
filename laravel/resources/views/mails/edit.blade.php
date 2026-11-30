@extends('layouts.app')

@section('title', 'Edit Surat')

@section('content')

<a href="{{ route('mail.index') }}" class="btn">Kembali</a>

<h1>Edit Surat</h1>
<hr>

<h4>Subjek Awal: {{ $mail->subject }}</h4>
<h4>Pengirim Awal: {{ $mail->sender }}</h4>
<h4>Penerima Awal: {{ $mail->receiver }}</h4>
<h4>Isi Awal:</h4>
<p>" {{ $mail->body }} "</p>

<hr>

<h4>Edit:</h4>
<form action="{{ route('mail.update', $mail->id) }}" method="post">

@csrf
@method('PUT')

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
<label for="sender">Pengirim</label>
<input type="text" name="sender" id="sender" value="{{ old('sender') }}">
@error('sender')
    <div class="error">{{ $message }}</div>
@enderror
<label for="receiver">Penerima</label>
<input type="text" name="receiver" id="receiver" value="{{ old('body') }}">
@error('receiver')
    <div class="error">{{ $message }}</div>
@enderror

<button type="submit" class="btn">Simpan</button>

</form>

@endsection