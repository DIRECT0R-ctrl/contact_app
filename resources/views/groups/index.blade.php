<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Groups</title>
</head>
<body>
  <h1>Groups</h1>

  @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
  @endif

  <p><a href="/groups/create">+ Create Group</a></p>

  <ul>
    @forelse ($groups as $group)
      <li>
        {{ $group->name }}
        — <a href="/groups/{{ $group->id }}/edit">Edit</a>
      </li>
    @empty
      <li>No groups yet.</li>
    @endforelse
  </ul>
</body>
</html>

