<!DOCTYPE html>
<html>
<head>
    <title>Add Appointment</title>
</head>
<body>

<h2>Add Appointment</h2>

<form method="POST" action="{{ route('appointments.store') }}">
    @csrf

    <input type="text" name="patient_name" placeholder="Patient Name"><br><br>
    <input type="text" name="doctor_name" placeholder="Doctor Name"><br><br>
    <input type="date" name="appointment_date"><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
