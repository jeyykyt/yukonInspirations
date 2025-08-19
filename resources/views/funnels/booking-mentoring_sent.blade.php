<p>You’ve received a new booking request:</p>

<ul>
    <li><strong>Name:</strong> {{ $full_name }}</li>
    <li><strong>Email:</strong> {{ $user_email }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
    <li><strong># of people:</strong> {{ $people ?? '—' }}</li>
    <li><strong>Kids’ ages:</strong> {{ $kids_ages ?? '—' }}</li>
    <li><strong>Notes:</strong><br>{{ nl2br(e($notes)) }}</li>
    <li><strong>Preferred Date & Time:</strong> {{ $date ?? '—' }} {{ $time ?? '' }}</li>
</ul>
