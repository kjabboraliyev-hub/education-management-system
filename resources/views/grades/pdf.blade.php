<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Baholar Jurnali</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .meta {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Baholar Jurnali</h2>
        <p>Sana: {{ now()->format('d.m.Y H:i') }}</p>
    </div>

    @if($grades->isEmpty())
        <p style="text-align: center;">Ma'lumot topilmadi.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Talaba</th>
                    <th>Kurs</th>
                    <th>Baho</th>
                    <th>Izoh</th>
                    <th>Sanasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                <tr>
                    <td>{{ $grade->student->name }}</td>
                    <td>{{ $grade->course->name }}</td>
                    <td>
                        {{ $grade->grade }} ({{ $grade->letter_grade }})
                    </td>
                    <td>{{ $grade->remarks ?? '-' }}</td>
                    <td>{{ $grade->graded_at->format('d.m.Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
