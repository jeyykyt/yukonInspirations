<p>Hi {{ $full_name }},</p>
<p>Thanks for your mentoring request. Here’s what we received:</p>
<ul>
    <li><strong>Mentoring Type:</strong> {{ $mentoring_type_label }}</li>
    <li><strong>Preferred Date & Time:</strong> {{ $date }} {{ $time }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
    <li><strong>Email:</strong> {{ $email }}</li>
</ul>

<p><strong>Your learning goals:</strong></p>
<p>{!! nl2br(e($learning_goals)) !!}</p>

<p>We’ll be in touch shortly.<br>— {{ config('mail.from.name') }}</p>
