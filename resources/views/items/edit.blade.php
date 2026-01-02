<h1>Edit Item</h1>
<form method="POST" action="{{ route('items.update',$item->id) }}">
@csrf
@method('PUT')
<input name="name" value="{{ $item->name }}">
<textarea name="description">{{ $item->description }}</textarea>
<button type="submit">Update</button>
</form>
