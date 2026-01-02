<h1>Admin Panel</h1>
<table>
<tr><th>ID</th><th>Name</th><th>Role</th></tr>
@foreach($users as $u)
<tr>
<td>{{ $u->id }}</td>
<td>{{ $u->name }}</td>
<td>{{ $u->role }}</td>
</tr>
@endforeach
</table>
