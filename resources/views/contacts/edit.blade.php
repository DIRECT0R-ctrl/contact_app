<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Contact</title></head>
<body>
<h1>Edit Contact</h1>

@if($errors->any())
  <ul style="color:red">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form method="POST" action="/contacts/{{ $contact->id }}">
  @csrf
  @method('PUT')

  <p>
    <label>Group</label><br>
    <select name="group_id" required>
      @foreach($groups as $g)
        <option value="{{ $g->id }}"
          {{ old('group_id', $contact->group_id) == $g->id ? 'selected' : '' }}>
          {{ $g->name }}
        </option>
      @endforeach
    </select>
  </p>

  <p>
    <label>Name</label><br>
    <input type="text" name="name" value="{{ old('name', $contact->name) }}" required>
  </p>

  <p>
    <label>Email</label><br>
    <input type="email" name="email" value="{{ old('email', $contact->email) }}">
  </p>

  <p>
    <label>Phone</label><br>
    <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}">
  </p>

  <button type="submit">Update</button>
</form>

<p><a href="/contacts">Back</a></p>
</body>
</html>

