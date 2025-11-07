{{-- This file is used to store sidebar items, inside the Backpack admin panel --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user') }}"><i class="nav-icon la la-users"></i> Users</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('module') }}"><i class="nav-icon la la-bookmark"></i> Modules</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('course-material') }}"><i class="nav-icon la la-file-pdf"></i> Course Materials</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('grade') }}"><i class="nav-icon la la-check-square"></i> Grades</a></li>
@if(backpack_auth()->check() && !backpack_user()->isStudent())
    <li class="nav-item"><a class="nav-link" href="{{ backpack_url('announcement') }}"><i class="nav-icon la la-bell"></i> Announcements</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ backpack_url('elfinder') }}"><i class="nav-icon la la-files-o"></i> <span>{{ trans('backpack::crud.file_manager') }}</span></a></li>
    <li class="nav-item"><a class="nav-link" href="{{ backpack_url('message') }}"><i class="nav-icon la la-paper-plane"></i><span>Sent Messages</span></a></li>
@endif
@if(backpack_auth()->check() && backpack_user()->isSuperAdmin())
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('activity-log') }}"><i class="nav-icon la la-stream"></i> Activity Logs</a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('backup') }}'><i class='nav-icon la la-hdd-o'></i> Backups</a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('log') }}'><i class='nav-icon la la-terminal'></i> Logs</a></li>
@endif