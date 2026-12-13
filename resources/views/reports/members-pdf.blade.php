<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p.meta { color: #666; margin-top: 0; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f3f3; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="meta">Generated {{ now()->format('M j, Y g:ia') }} · {{ $members->count() }} record(s)</p>

    <table>
        <thead>
            <tr>
                <th>Parish ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Membership Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $member)
                <tr>
                    <td>{{ $member->parish_id }}</td>
                    <td>{{ $member->first_name }} {{ $member->surname }}</td>
                    <td>{{ ucfirst($member->gender ?? '—') }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $member->membership_status)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>