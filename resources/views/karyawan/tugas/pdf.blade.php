<h1 align="center">Data Tugas</h1>
<h3 align="center">Tanggal : {{ $tanggal }}</h3>
<h3 align="center">Pukul : {{ $jam }}</h3>
<hr>

<table width="100%">
    <tbody>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td>{{ auth()->user()->name }}</td>
        </tr>

        <tr>
            <td>Email</td>
            <td>:</td>
            <td>{{ auth()->user()->email }}</td>
        </tr>

        @foreach($tugas as $t)
        <tr>
            <td>Tugas</td>
            <td>:</td>
            <td>{{ $t->tugas }}</td>
        </tr>

        <tr>
            <td>Tanggal Mulai</td>
            <td>:</td>
            <td>{{ $t->tanggal_mulai }}</td>
        </tr>

        <tr>
            <td>Tanggal Selesai</td>
            <td>:</td>
            <td>{{ $t->tanggal_selesai }}</td>
        </tr>
        @endforeach

    </tbody>
</table>
<hr>