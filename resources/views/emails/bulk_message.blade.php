@component('mail::message')

{{-- The subject is already set by the Mailable, so we just render the body --}}

{!! $body !!}

Regards,<br>
Impact Bible School
@endcomponent