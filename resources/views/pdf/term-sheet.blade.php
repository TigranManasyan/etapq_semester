<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Term sheet — {{ $sheet['group']->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 14px; margin: 0 0 4px; }
        .meta { font-size: 10px; color: #555; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: center; }
        th { background: #eee; }
        td.name { text-align: left; }
    </style>
</head>
<body>
    <h1>{{ $sheet['group']->name }} — {{ $sheet['group']->major->name }}</h1>
    <div class="meta">{{ $sheet['year']->label }} · {{ ucfirst($sheet['semester']->name) }} semester</div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Ուսանող</th>
                @foreach($sheet['subjects'] as $subject)
                    <th>{{ $subject->code ?: $subject->name }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($sheet['students'] as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="name">{{ $student->fullName() }}</td>
                    @foreach($sheet['subjects'] as $subject)
                        @php $grade = $sheet['grades'][$student->id][$subject->id] ?? null; @endphp
                        <td>{{ $grade === null ? '—' : number_format($grade, 2) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
