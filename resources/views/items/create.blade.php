<h1>Add Item</h1>
<form method="POST" action="{{ route('items.store') }}">
@csrf
<input name="name" placeholder="Item name">
<textarea name="description"></textarea>
<button type="submit">Save</button>
</form>
