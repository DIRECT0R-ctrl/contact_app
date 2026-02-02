<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create Group</title>
</head>
<body>
  <h1>Create Group</h1>

  @if ($errors->any())
    <ul style="color: red;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="/groups">
    @csrf

    <label>
      Group name:
      <input type="text" name="name" value="{{ old('name') }}" />
    </label>

    <button type="submit">Save</button>
  </form>

  <p><a href="/groups">← Back</a></p>
</body>
</html>

