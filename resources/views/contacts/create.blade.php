<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Contact</title></head>
<body>
<h1>Create Contact</h1>

@if($errors->any())
  <ul style="color:red">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form method="POST" action="/contacts">
  @csrf

  <p>
    <label>Group</label><br>
    <select name="group_id" required>
      <option value="">-- choose --</option>
      @foreach($groups as $g)
        <option value="{{ $g->id }}" {{ old('group_id') == $g->id ? 'selected' : '' }}>
          {{ $g->name }}
        </option>
      @endforeach
    </select>
  </p>

  <p>
    <label>Name</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required>
  </p>

  <p>
    <label>Email</label><br>
    <input type="email" name="email" value="{{ old('email') }}">
  </p>

  <p>
    <label>Phone</label><br>
    <input type="text" name="phone" value="{{ old('phone') }}">
  </p>

  <button type="submit">Save</button>
</form>

<p><a href="/contacts">Back</a></p>
</body>
</html>

