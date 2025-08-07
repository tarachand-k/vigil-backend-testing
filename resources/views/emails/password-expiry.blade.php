<x-mail::message>
# Password Expiration Notice

Hello {{ $name }},

Your password for the Vigil System will expire in **{{ $daysRemaining }}** {{ Str::plural('day', $daysRemaining) }}.

Please change your password before it expires to avoid any interruption in access to the system.

<x-mail::button :url="$url">
    Change Password
</x-mail::button>

If you don't change your password before it expires, you will be required to change it the next time you log in.

Thank you,<br>
{{ config('app.name') }} Team
</x-mail::message> 