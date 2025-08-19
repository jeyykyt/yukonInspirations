<p>Hi {{ $full_name }},</p>

<p>Thanks for contacting <strong>Yukon Inspirations</strong> — we got your message and we’ll reply soon.
    Here’s a copy for your records:</p>

<ul>
    <li><strong>Name:</strong> {{ $full_name }}</li>
    <li><strong>Email:</strong> {{ $email }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
</ul>

<p><strong>Your Message:</strong></p>
<p>{!! nl2br(e($user_message)) !!}</p>

<p>Warmly,<br>{{ config('mail.from.name') }}<br>
    <a href="mailto:info@yukoninspirations.com">info@yukoninspirations.com</a></p>
