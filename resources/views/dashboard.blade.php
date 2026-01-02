<h1>Dashboard</h1>
<p>Welcome {{ auth()->user()->name }}</p>
<a href="/items">My Items</a>
@if(auth()->user()->role=='admin')
<a href="/admin">Admin Panel</a>
@endif
