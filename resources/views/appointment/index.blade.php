<!DOCTYPE html>
<html>
<head>
    <title>Appointments</title>
</head>
<body>

<h2>Appointments</h2>

<a href="{{ route('appointments.create') }}">Add Appointment</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Patient</th>
        <th>Doctor</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    @foreach($appointments as $appointment)
    <tr>
        <td>{{ $appointment->patient_name }}</td>
        <td>{{ $appointment->doctor_name }}</td>
        <td>{{ $appointment->appointment_date }}</td>
        <td>
            <a href="{{ route('appointments.edit', $appointment->id) }}">Edit</a>

            <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
