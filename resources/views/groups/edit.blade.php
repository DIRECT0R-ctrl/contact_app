<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Group</title>
</head>
<body>
  <h1>Edit Group</h1>

  @if ($errors->any())
    <ul style="color: red;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="/groups/{{ $group->id }}">
    @csrf
    @method('PUT')

    <label>
      Group name:
      <input type="text" name="name" value="{{ old('name', $group->name) }}" />
    </label>

    <button type="submit">Update</button>
  </form>

  <p><a href="/groups">← Back</a></p>
</body>
</html>

