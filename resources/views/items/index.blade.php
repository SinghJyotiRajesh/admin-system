<h1>My Items</h1>
<a href="{{ route('items.create') }}">Add Item</a>

@foreach($items as $item)
<p>
{{ $item->name }}
<a href="{{ route('items.edit',$item->id) }}">Edit</a>
<form method="POST" action="{{ route('items.destroy',$item->id) }}">
@csrf
@method('DELETE')
<button>Delete</button>
</form>
</p>
@endforeach
