<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {

        // WordPress environmet
        require(dirname(__FILE__) . '/../../../../wp-load.php');

        // it allows us to use wp_handle_upload() function
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        echo $_REQUEST['event-name'];
        if (!empty($_FILES['event-picture'])) {
                $upload = wp_handle_upload(
                        $_FILES['event-picture'],
                        array('test_form' => false)
                );

                if (! empty($upload['error'])) {
                        error_log($upload['error']);
                        wp_die($upload['error']);
                }


                $filepath = $upload['url'];
                error_log($filepath . '   created path for the image');
                $attachment_id = wp_insert_attachment(
                        array(
                                'guid'           => $upload['url'],
                                'post_mime_type' => $upload['type'],
                                'post_title'     => basename($upload['file']),
                                'post_content'   => '',
                                'post_status'    => 'inherit',
                        ),
                        $upload['file']
                );
                require_once(__DIR__ . '/../model/body-busters-events-handler.php');
                $handler = new BodyBustersEventsHander();
                $handler->insert_event($_REQUEST['event-name'], $filepath);

?>

                <span> request sucessfull </span>
        <?php
        } else {
                error_log('request_failed');
        ?>
                <span> request failed </span>
<?php
        }
}
