@extends('layouts.app')

@section('title', 'Terkirim')

@section('content')

<h1>Surat Terkirim</h1>
<hr>

<p><a href="{{ route('mail.create') }}" class="btn">>Tulis Surat</a></p>

<table>
    <thead>
        <tr>
            <th>Subjek</th>
            <th>Penerima</th>
            <th>Tanggal Diterima</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mails as $mail)
        <tr>
            <td>{{ $mail->subject ?? 'no subject' }}</td>
            <td>{{ $mail->receiver ?? 'unknown' }}</td>
            <td>{{ $mail->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
            <td>
                <a href="{{ route('mail.show', $mail->id) }}" class="btn">Baca</a>
                @if ($mail->created_at?->gt(now()->subMinutes(10)))
                    <a href="{{ route('mail.edit', $mail->id) }}" class="btn-edt">Edit</a>
                @endif
                @if ($mail->created_at?->gt(now()->subMinutes(10)))
                <form class="inline" action="{{ route('mail.destroy', $mail->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-del">Hapus</button>
                </form>
                @endif
                
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Belum ada email masuk</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection

