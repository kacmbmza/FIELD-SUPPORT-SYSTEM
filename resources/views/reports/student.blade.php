<!DOCTYPE html>
<html>
<head>
    <title>Student Field Report</title>
    <style>
        body { font-family: Arial; font-size: 12px; }
        h2 { text-align: center; }
        .section { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 6px; }
    </style>
</head>
<body>

<h2>STUDENT FIELD REPORT</h2>

<div class="section">
    <strong>Name:</strong> {{ $student->name ?? '' }} <br>
</div>

<div class="section">
    <h4>PLACEMENT</h4>
    @foreach($student->placements as $p)
        <p>
            Organization: {{ $p->organization->name ?? '' }} <br>
            Supervisor: {{ $p->supervisor->user->name ?? '' }} <br>
            Status: {{ $p->status }}
        </p>
    @endforeach
</div>

<div class="section">
    <h4>LOGBOOKS</h4>
    <table>
        <tr>
            <th>Date</th>
            <th>Activity</th>
        </tr>
        @foreach($student->logbooks as $log)
        <tr>
            <td>{{ $log->log_date }}</td>
            <td>{{ $log->activity_title }}</td>
        </tr>
        @endforeach
    </table>
</div>

<div class="section">
    <h4>EVALUATION</h4>
    @foreach($student->evaluations as $e)
        <p>
            Total Score: {{ $e->total_score }} <br>
            Result: {{ $e->result }}
        </p>
    @endforeach
</div>

</body>
</html>