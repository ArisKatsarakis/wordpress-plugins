<?php
require_once(__DIR__ . '/body-busters-events-entity.php');
class BodyBustersEventsHander
{

        function select_all_events(): array
        {
                global $wpdb;
                $events_table = $wpdb->prefix . 'body_buster_events';
                $sql = "select * from $events_table;";
                $results = $wpdb->get_results($sql);
                error_log(json_encode($results));
                return $results;
        }

        function insert_event($title, $picture_path)
        {

                global $wpdb;
                $events_table = $wpdb->prefix . 'body_buster_events';
                $update = $wpdb->insert($events_table, ['event_title' => $title, 'event_image_path' => $picture_path]);
        }
}
