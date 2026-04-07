<form action="{{route('login.check')}}" method="post">
    @csrf 
    Email: <input type="email" name="email"> <br>
    Password: <input type="password" name="password"> <br>

    <button type="submit">Login</button>
</form>