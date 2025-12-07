<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lamaran Diterima</title>
</head>
<body>
   <p>Hi {{ $application->user->name }},</p>

<p>Thanks for applying to <strong>{{ $application->job->title }}</strong>.</p>

<p>Download CV: <a href="{{ $cvUrl }}" target="_blank">Click to download</a></p>

<p>Note: link akan kedaluwarsa dalam 48 jam.</p>
</body>
</html>