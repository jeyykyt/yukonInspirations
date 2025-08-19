<p>New mentoring inquiry:</p>
<ul>
    <li><strong>Name:</strong> {{ $full_name }}</li>
    <li><strong>Phone:</strong> {{ $phone }}</li>
    <li><strong>Email:</strong> {{ $email }}</li>
    <li><strong>Mentoring Type:</strong> {{ $mentoring_type_label }}</li>
    <li><strong>Preferred Date & Time:</strong> {{ $date }} {{ $time }}</li>
</ul>

<p><strong>What they’d like to learn:</strong></p>
<p>{!! nl2br(e($learning_goals)) !!}</p>
