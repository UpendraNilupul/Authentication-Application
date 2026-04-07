<h2>Dashboard</h2>
<p>welcome {{Auth::user()->name}}!</p>
<form action="{{route('logout')}}" method="post">
    @csrf 
    <button type="submit">Logout</button>
</form>