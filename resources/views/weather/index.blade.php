<!DOCTYPE html>
<html>
<head>
    <title>Weather Report</title>
    <style>
        
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

<h2 style="text-align:center;">City Weather Report</h2>

<table align="center">
    <tr>
        <th>City</th>
        
		<th>daily date</th>
        <th>Max Temperature (°C)</th>
        <th>Wind Speed</th>
        <th>Weather Code</th>
    </tr>

    @foreach($weatherData as $data)
		@foreach($data['daily_time'] as $index => $dailyData)
        <tr>
            <td>{{ $data['city'] ?? 'N/A'  }}</td>
            <td>{{ $dailyData ?? 'N/A' }}</td>
			<td>{{ $data['daily_max'][$index] ?? 'N/A' }} </td>
            <td>{{ $data['weather']['windspeed'] ?? 'N/A' }}</td>
            <td>{{ $data['weather']['weathercode'] ?? 'N/A' }}</td>
        </tr>
		@endforeach
    @endforeach

</table>

</body>
</html>
