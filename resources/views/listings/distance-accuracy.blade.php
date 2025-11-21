<!DOCTYPE html>
<html>
<head>
    <title>Distance Accuracy</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Haversine vs Google Maps Distance Accuracy</h2>

    <table>
        <thead>
            <tr>
                <th>Hostel Name</th>
                <th>Haversine Distance (km)</th>
                <th>Google Maps Distance (km)</th>
                <th>Accuracy (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $row)
                <tr>
                    <td>{{ $row['hostel_name'] }}</td>
                    <td>{{ $row['haversine_distance_km'] }}</td>
                    <td>{{ $row['openroute_distance_km'] }}</td>
                    <td>{{ $row['accuracy_percent'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
