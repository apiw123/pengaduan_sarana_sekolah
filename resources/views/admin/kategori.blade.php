<h2>Kategori</h2>

<form method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama kategori">
    <button type="submit">Tambah</button>
</form>

<hr>

@foreach($data as $d)
    <p>
        {{ $d->nama_kategori }}

        <a href="/kategori/edit/{{ $d->id }}">Edit</a>
        <a href="/kategori/delete/{{ $d->id }}">Hapus</a>
    </p>
@endforeach