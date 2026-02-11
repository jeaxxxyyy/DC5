<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
</head>
<body>

<h2>Edit Appointment</h2>

<form method="POST" action="{{ route('appointments.update', $appointment->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="patient_name" value="{{ $appointment->patient_name }}"><br><br>
    <input type="text" name="doctor_name" value="{{ $appointment->doctor_name }}"><br><br>
    <input type="date" name="appointment_date" value="{{ $appointment->appointment_date }}"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
