<h2 style="text-align:center;">LOGIN</h2>

@if(session('error'))
<p style="color:red;text-align:center;">{{ session('error') }}</p>
@endif

<form method="POST" style="width:300px;margin:auto;">
    @csrf

    <input type="text" name="username" placeholder="Username" style="width:100%;margin-bottom:10px;"><br>
    <input type="password" name="password" placeholder="Password" style="width:100%;margin-bottom:10px;"><br>

    <button style="width:100%;background:blue;color:white;">Login</button>
</form>

<p style="text-align:center;">admin / 123 atau siswa / 123</p>