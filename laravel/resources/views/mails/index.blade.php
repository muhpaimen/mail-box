@extends('layouts.app')

@section('title', 'Kotak Surat')

@section('content')

<h1>Kotak Masuk</h1>
<hr>

<p><a href="{{ route('mail.create') }}" class="btn">>Tulis Surat</a></p>

<table>
    <thead>
        <tr>
            <th>Status</th>
            <th>Subjek</th>
            <th>Dari</th>
            <th>Tanggal Diterima</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mails as $mail)
        <tr>
            <td>
                @if ($mail->status == 'belum')
                    <span style="color: red;">!Belum Dibaca!</span>
                @endif
                @if ($mail->status == 'dibaca')
                    <span>dibaca</span>
                @endif
            </td>
            <td>{{ $mail->subject ?? 'no subject' }} </td>
            <td>{{ $mail->sender ?? 'unknown' }}</td>
            <td>{{ $mail->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
            <td>
                <a href="{{ route('mail.show', $mail->id) }}" class="btn">Baca</a>
                <form class="inline" action="{{ route('mail.destroy', $mail->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-del">Hapus</button>
                </form>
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

