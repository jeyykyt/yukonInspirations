<p>New Mini Session inquiry:</p>
<ul>
    <li><strong>Name:</strong> {{ $full_name }}</li>
    <li><strong>Email:</strong> {{ $user_email }}</li>
    <li><strong>Adults (names & relationship to you):</strong> {{ $people }}</li>
    <li><strong>Children (names & ages):</strong> {{ $kids_ages }}</li>
</ul>

<p><strong>Session Notes / Preferences:</strong></p>
<p>{!! nl2br(e($notes)) !!}</p>
