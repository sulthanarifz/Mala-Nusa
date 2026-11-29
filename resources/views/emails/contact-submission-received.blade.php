<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Submission</title>
</head>

<body>
    <h2>New Contact Submission</h2>

    <p>
        A new message has been submitted through the Mala Nusa website.
    </p>

    <hr>

    <p>
        <strong>Name:</strong>
        {{ $submission->first_name }} {{ $submission->last_name }}
    </p>

    <p>
        <strong>Email:</strong>
        {{ $submission->email }}
    </p>

    <p>
        <strong>Subject:</strong>

        @if ($submission->subject === 'other' && $submission->custom_subject)
            {{ $submission->custom_subject }}
        @else
            {{ $submission->subject }}
        @endif
    </p>

    <p>
        <strong>Message:</strong>
    </p>

    <p>
        {!! nl2br(e($submission->message)) !!}
    </p>

    <hr>

    <p>
        Reply directly to this email to respond to
        {{ $submission->first_name }}.
    </p>
</body>
</html>