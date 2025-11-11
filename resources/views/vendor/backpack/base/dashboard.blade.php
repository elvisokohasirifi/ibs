@extends(backpack_view('blank'))

@php
    // 1. Fetch active announcements
    $announcements = App\Models\Announcement::active()->latest()->get();

    $widgets['before_content'][] = [
        'type'        => 'heading',
        'heading'     => 'Welcome ' . explode(' ', backpack_user()->name)[0] . '!',
        'description'      => 'Upcoming events and announcements will be displayed below',
        'class' => 'mb-5'
    ];

    if (!backpack_user()->isStudent()) {
        $studentCount = App\Models\User::where('role', 'student')->count();
        $adminCount = App\Models\User::where('role', 'admin')->count();
        $moduleCount = App\Models\Module::count();
        $materialCount = App\Models\CourseMaterial::count();

        Widget::add()->to('after_content')->type('div')->class('row')->content([
            Widget::make()
                ->type('progress')
                ->class('card border-0 text-white bg-primary mb-2')
                ->progressClass('progress-bar')
                ->value($studentCount)
                ->description('Students.')
                ->hint('All registered students.'),
            Widget::make()
                ->type('progress')
                ->class('card border-0 text-white bg-success mb-2')
                ->progressClass('progress-bar')
                ->value($adminCount)
                ->description('Admins.')
                ->hint('All admins')
                ->onlyHere(), 
            Widget::make()
                ->type('progress')
                ->class('card border-0 text-white bg-danger mb-2')
                ->value($moduleCount)
                ->progressClass('progress-bar')
                ->description('Modules.')
                ->hint('Modules added'),
            Widget::make([
                'type' => 'progress',
                'class'=> 'card border-0 text-white bg-dark mb-2',
                'progressClass' => 'progress-bar',
                'value' => $materialCount,
                'description' => 'Course Materials.',
                'hint' => 'Course Materials uploaded',
            ]),
        ]);

        Widget::add(
            [
                'type'    => 'div',
                'class'   => 'row mb-4 border-top mt-4',
            ]
        )->to('after_content');

        $modulesWithAvg = App\Models\Module::withAvg('grades', 'score')
                                ->orderBy('sequence_order')
                                ->get();
        
        $moduleWidgets = [];
        foreach ($modulesWithAvg as $module) {
            
            // Format the score, e.g., "85.2%" or "N/A"
            $average = $module->grades_avg_score;
            $formattedScore = $average ? number_format($average, 1) . '%' : 'N/A';
            
            // Create a card widget for each module
            $moduleWidgets[] = Widget::make()
                ->type('card')
                ->wrapper(['class' => 'col-sm-6 col-lg-3 mb-4']) // Puts 4 cards per row
                ->class('card h-100 text-center') // Center-align the text
                ->content([
                    'header' => $module->name,
                    'body'   => "
                        <div class='display-4'>{$formattedScore}</div>
                        <small class='text-muted'>Class Average</small>
                    "
                ]);
        }

        // Add the row of module cards to the dashboard
        if (!empty($moduleWidgets)) {
            Widget::add()->to('after_content')
                ->type('div')
                ->class('row')
                ->content($moduleWidgets);
        }

        Widget::add(
            [
                'type'    => 'div',
                'class'   => 'row mb-4 border-top mt-4',
            ]
        )->to('after_content');
    }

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
             Widget::add()->to('after_content')->type('alert')->class('alert alert-light text-dark border-0 text-center')->content('No active announcements at this time.');
        } else {
            // 4. Add all announcement widgets into a SINGLE row container
            Widget::add()->to('after_content')
                ->type('div')
                ->class('row') // The Bootstrap row that keeps them together
                ->content($announcementWidgets);
        }
@endphp