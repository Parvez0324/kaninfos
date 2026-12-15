<!DOCTYPE html>
<html>
<head>
    <title>New Contact Form Submission</title>
</head>
<body>
    <h1>New Message from Kan Infocom Website</h1>
    <p>You have received a new message from the contact form.</p>
    <hr>
    <p><strong>Name:</strong> {{ $data['name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Contact Number:</strong> {{ $data['contactNo'] }}</p>
    <hr>
    <h2>Message:</h2>
    <p>
        {{ $data['message'] }}
    </p>
</body>
</html>