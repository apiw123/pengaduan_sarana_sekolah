<h2>Edit Kategori</h2>

<form method="POST" action="/kategori/update/{{ $data->id }}">
    @csrf
    <input type="text" name="nama" value="{{ $data->nama_kategori }}">
    <button type="submit">Update</button>
</form>