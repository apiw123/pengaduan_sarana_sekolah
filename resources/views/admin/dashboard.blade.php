<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

table{
    background:white;
    border-collapse: collapse;
}

th{
    background:#007bff;
    color:white;
}

td, th{
    padding:10px;
}

button{
    background:#007bff;
    color:white;
    border:none;
    padding:5px 10px;
    border-radius:5px;
}

input, select{
    padding:5px;
}
</style>

<h1 style="text-align:center;">DASHBOARD ADMIN</h1>
<hr>

<a href="/logout" style="float:right;background:red;color:white;padding:5px 10px;">Logout</a>

<!-- FILTER -->
<form method="GET" style="margin-bottom:20px;">
    <input type="date" name="tanggal">

    <select name="bulan">
        <option value="">-- Bulan --</option>
        <option value="1">Jan</option>
        <option value="2">Feb</option>
        <option value="3">Mar</option>
        <option value="4">Apr</option>
        <option value="5">Mei</option>
        <option value="6">Jun</option>
        <option value="7">Jul</option>
        <option value="8">Agu</option>
        <option value="9">Sep</option>
        <option value="10">Okt</option>
        <option value="11">Nov</option>
        <option value="12">Des</option>
    </select>

    <select name="kategori">
        <option value="">-- Kategori --</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
        @endforeach
    </select>

    <input type="text" name="cari" placeholder="Cari aspirasi...">

    <button type="submit">Filter</button>
</form>

<div style="display:flex;gap:20px;margin-bottom:20px;">
    <div style="background:white;padding:20px;border-radius:10px;">
        Total Aspirasi<br>
        <b>{{ count($data) }}</b>
    </div>

    <div style="background:white;padding:20px;border-radius:10px;">
        Selesai<br>
        <b>{{ $data->where('status','selesai')->count() }}</b>
    </div>

    <div style="background:white;padding:20px;border-radius:10px;">
        Proses<br>
        <b>{{ $data->where('status','proses')->count() }}</b>
    </div>
</div>

<!-- TABEL -->
<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>No</th>
        <th>Isi</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->isi }}</td>
        <td>{{ $d->kategori->nama_kategori ?? '-' }}</td>

        <td>
            @if($d->status == 'proses')
                <span style="color:orange;">Proses</span>
            @elseif($d->status == 'selesai')
                <span style="color:green;">Selesai</span>
            @else
                <span style="color:red;">Ditolak</span>
            @endif
        </td>

        <td>
            <a href="/status/{{ $d->id }}"
            onclick="return confirm('Yakin ubah jadi selesai?')"
            style="background:green;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">
            Selesai
            </a>

            <a href="/detail/{{ $d->id }}"
            style="background:blue;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">
            Detail
            </a>

            <a href="/feedback/{{ $d->id }}"
            style="background:orange;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">
            Feedback
            </a>
        </td>
    </tr>
    @endforeach
</table>