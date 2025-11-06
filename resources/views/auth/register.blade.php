<form method="POST" action="/register">
    @csrf

    <input type="text" placeholder="email" name="email" required></input>
    <input type="password" placeholder="password" name="password" required></input>
    <input type="password" placeholder="confirm password" name="confirm_password" required></input>

    <button type="submit">submit</button>
</form>

<a href="{{ route('login') }}">login</a>

@if ($errors->any())
    <p style="color: red;">{{ $errors->first() }}</p>
@endif