<x-mail::message>
@if($isNewUser)
# Welcome to Vigil System

Hello {{ $name }},

Your account has been created in the Vigil System. Please use the temporary password below to log in:
@else
# Password Reset

Hello {{ $name }},

Your password has been reset in the Vigil System. Please use the temporary password below to log in:
@endif

<x-mail::panel>
{{ $temporaryPassword }}
</x-mail::panel>

**Important**: For security reasons, you will be required to change this password when you log in.

<x-mail::button :url="$url">
    Login Now
</x-mail::button>

Thank you,<br>
{{ config('app.name') }} Team
</x-mail::message> 