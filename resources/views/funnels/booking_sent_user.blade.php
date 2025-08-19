<p>Thank you for your booking request with Yukon Inspirations! Below is a copy of the details you've submitted:</p>

<ul>
    <li><strong>Name:</strong> {{ $full_name }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
    <li><strong># of people:</strong> {{ $people ?? '—' }}</li>
    <li><strong>Kids’ ages:</strong> {{ $kids_ages ?? '—' }}</li>
    <li><strong>Notes:</strong><br>{{ nl2br(e($notes)) }}</li>
    <li><strong>Preferred Date & Time:</strong> {{ $date ?? '—' }} {{ $time ?? '' }}</li>
    <li><strong>Email:</strong> {{ $user_email }}</li> <!-- Include the user's email -->
</ul>

<p>We will review your request and get in touch with you shortly to confirm your session details. We look forward to working with you!</p>

<p>Thank you for choosing Yukon Inspirations!</p>
