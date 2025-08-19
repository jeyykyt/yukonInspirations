<p>New contact message:</p>
<ul>
    <li><strong>Name:</strong> {{ $full_name }}</li>
    <li><strong>Email:</strong> {{ $email }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
</ul>

<p><strong>Message:</strong></p>
<p>{!! nl2br(e($user_message)) !!}</p>
