<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact</title>
</head>
<body>

    <h1>Edit Contact</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contacts.update', $contact) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $contact->name) }}"
            >
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $contact->email) }}"
            >
        </div>

        <br>

        <button type="submit">Update Contact</button>
    </form>

    <br>

    <a href="{{ route('contacts.index') }}">Back to Contacts</a>

</body>
</html>