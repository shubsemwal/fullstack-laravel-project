<!DOCTYPE html>
<html>
<head>
    <title>Teams</title>
</head>
<body>

<h1>Our Teams</h1>

@foreach ($teams as $team)
    <h2>{{ $team->name }}</h2>

    <ul>
        @foreach ($team->members as $member)
            <li>
                {{ $member->name }} - {{ $member->position }}
            </li>
        @endforeach
    </ul>
@endforeach

</body>
</html>
