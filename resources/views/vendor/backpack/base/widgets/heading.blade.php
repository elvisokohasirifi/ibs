@includeWhen(!empty($widget['wrapper']), 'backpack::widgets.inc.wrapper_start')
    <div class="{{ $widget['class'] ?? 'heading' }} animated fadeIn">
        <h1 class="display-3">{!! $widget['heading'] !!}</h1>
        <p>{!! $widget['description'] !!}</p>
    </div>
@includeWhen(!empty($widget['wrapper']), 'backpack::widgets.inc.wrapper_end')