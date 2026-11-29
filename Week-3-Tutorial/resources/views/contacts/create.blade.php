<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contact</title>
</head>
<body>

    <h1>Add Contact</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf

        <div>
            <label>Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
            >
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
            >
        </div>

        <br>

        <button type="submit">Save Contact</button>
    </form>

    <br>

    <a href="{{ route('contacts.index') }}">Back to Contacts</a>

</body>
</html>