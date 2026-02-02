<!doctype html>
<html>
<head><meta charset="utf-8"><title>Contacts</title></head>
<body>
<h1>Contacts</h1>

@if(session('success'))
  <p style="color:green">{{ session('success') }}</p>
@endif

<p>
  <a href="/contacts/create">+ Create Contact</a> |
  <a href="/groups">Go to Groups</a>
</p>

<form method="GET" action="/contacts">
  <select name="group_id">
    <option value="">-- All groups --</option>
    @foreach($groups as $g)
      <option value="{{ $g->id }}" {{ request('group_id') == $g->id ? 'selected' : '' }}>
        {{ $g->name }}
      </option>
    @endforeach
  </select>

  <input type="text" name="q" placeholder="Search by name" value="{{ request('q') }}">
  <button type="submit">Filter</button>
</form>

<table border="1" cellpadding="6" cellspacing="0">
  <thead>
    <tr>
      <th>Name</th><th>Email</th><th>Phone</th><th>Group</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
  @forelse($contacts as $contact)
    <tr>
      <td>{{ $contact->name }}</td>
      <td>{{ $contact->email }}</td>
      <td>{{ $contact->phone }}</td>
      <td>{{ $contact->group?->name }}</td>
      <td>
        <a href="/contacts/{{ $contact->id }}/edit">Edit</a>
        <form method="POST" action="/contacts/{{ $contact->id }}" style="display:inline">
          @csrf
          @method('DELETE')
          <button type="submit" onclick="return confirm('Delete contact?')">Delete</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="5">No contacts yet.</td></tr>
  @endforelse
  </tbody>
</table>
</body>
</html>

