<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Confirmation</title>
</head>
<body>
    <h1>Appointment Confirmed</h1>

    <p>Hi {{ $appointment->user->name }},</p>

    <p>Your appointment has been confirmed with the following details:</p>

    <ul>
        <li>Service: {{ $appointment->service->name }}</li>
        <li>Date: {{ $appointment->appointment_date }}</li>
        <li>Time: {{ $appointment->appointment_time }}</li>
        <li>Status: {{ ucfirst($appointment->status) }}</li>
    </ul>

    <p>Thank you for using Medical RDV.</p>
</body>
</html>
