<div class="container-fluid">
        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="create_event_slider">
                <div class="mb-3">
                        <label for="event-name" class="form-label">Event Name</label>
                        <input type="text" class="form-control-lg" id="event-name"
                                name="event-name"
                                placeholder="Evolution Battle">
                </div>
                <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Event Picture</label>
                        <input type="file" class="form-control" id="event-picture" name="event-picture" onchange="onChangeImage(event);" />
                </div>
                <div class="mb-3">
                        <img alt="preview" id="event-image-preview" style="display: none;" />

                </div>
                <button type="submit" class="btn btn-primary"> Create Event </button>
        </form>
</div>
<?php

require_once(__DIR__ . '/../model/body-busters-events-handler.php');
$handler = new BodyBustersEventsHander();
$events = $handler->select_all_events();
foreach ($events   as $i => $value) {
        error_log($events[$i]->event_title);
        error_log($events[$i]->event_image_path);
?>
        <div class="container b-1">

                <h2> <?php echo $events[$i]->event_title ?> </h2>
                <img src="<?php echo $events[$i]->event_image_path ?> " alt="event-image" />

        </div>
<?php
}
