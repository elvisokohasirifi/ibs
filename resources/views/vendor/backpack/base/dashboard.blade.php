@extends(backpack_view('blank'))

@php
    // 1. Fetch active announcements
    $announcements = App\Models\Announcement::active()->latest()->get();

    $widgets['before_content'][] = [
        'type'        => 'jumbotron',
        'heading'     => 'Welcome ' . explode(' ', backpack_user()->name)[0] . '!',
        'content'      => 'Upcoming events and announcements will be displayed below'
    ];

    $announcementWidgets = [];
        foreach ($announcements as $announcement) {
            $announcementWidgets[] = Widget::make()
                ->type('card')
                // A. Wrapper: Sets the column width (e.g., 3 per row on large screens)
                ->wrapper(['class' => 'col-sm-6 col-lg-4 mb-4'])
                // B. Class: 'h-100' forces the card to fill the empty vertical space of the row
                ->class('card h-100')
                ->content([
                    'header' => $announcement->title . ' <small class="float-right text-muted" style="font-size: 0.6em; padding-top: 5px;">Expires: ' . $announcement->expiry_date->format('M d') . '</small>',
                    'body'   => nl2br(e($announcement->message)),
                ]);
        }

        if ($announcements->isEmpty()) {
             Widget::add()->to('after_content')->type('alert')->class('alert alert-primary text-center')->content('No active announcements at this time.');
        } else {
            // 4. Add all announcement widgets into a SINGLE row container
            Widget::add()->to('after_content')
                ->type('div')
                ->class('row') // The Bootstrap row that keeps them together
                ->content($announcementWidgets);
        }
@endphp