@if(session('success'))
    <div style="color: green; font-weight:bold">
        {{session('success')}}
    </div>
@endif

@if($errors->any())
    <div style="color: red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
@endif



<form method="POST" action="{{ route('register.store') }}">
    @csrf
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    Confirm Password: <input type="password" name="password_confirmation"><br>
 <button type="submit">Register</button>
</form>

<p>
    Already have an account
    <a href="{{route('login.form')}}">Click Here to login</a>
</p>

