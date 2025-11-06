<div style="border: 3px solid black;">
<form method="POST" action="/login">
    @csrf

    <input type="email" placeholder="email" name="email" required></input>
    <input type="password" placeholder="password" name="password" required></input>

    <button type="submit">submit</button>
</form>
</div>
<a href="{{ route('register') }}">registreer</a>

@if ($errors->any())
    <p style="color: red;">{{ $errors->first() }}</p>
@endif
