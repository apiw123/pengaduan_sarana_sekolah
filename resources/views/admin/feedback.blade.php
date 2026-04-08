<form method="POST" action="/feedback">
    @csrf
    <input type="hidden" name="id" value="{{ $id }}">

    <textarea name="isi"></textarea>

    <button type="submit">Kirim</button>
</form>