<p>Hi {{ $full_name }},</p>

<p>Thank you for your Mini Session request! Here’s what we received:</p>
<ul>
    <li><strong>Email:</strong> {{ $user_email }}</li>
    <li><strong>Adults (names & relationship to you):</strong> {{ $people }}</li>
    <li><strong>Children (names & ages):</strong> {{ $kids_ages }}</li>
</ul>

<p><strong>Your Session Notes / Preferences:</strong></p>
<p>{!! nl2br(e($notes)) !!}</p>


<p>We’ll be in touch shortly to confirm your booking.<br>— {{ config('mail.from.name') }}</p>
