<p>Hi {{ $full_name }},</p>

<p>Thanks for reserving your spot in our workshop! Here’s what we received:</p>
<ul>
    <li><strong>Email:</strong> {{ $user_email }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
    <li><strong>Location (City, Country):</strong> {{ $address }}</li>
</ul>

<p>We’ll be in touch shortly to confirm your spot and share next steps.</p>
<p>— {{ config('mail.from.name') }}</p>
