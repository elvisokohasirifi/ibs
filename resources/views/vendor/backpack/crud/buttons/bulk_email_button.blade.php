@if ($crud->hasAccess('list') && !backpack_user()->isStudent())
    <a href="{{ backpack_url('user/bulk-email') }}" class="btn btn-primary ml-2">
        <i class="la la-envelope"></i> Send Bulk Email
    </a>
@endif