<?php
class BodyBustersTableCreator
{
        public function create_events_tables()
        {
                global $wpdb;
                $table_name = $wpdb->prefix . 'body_buster_events';
                $charset_collate  = $wpdb->get_charset_collate();
                $sql = "CREATE TABLE $table_name (
                          id mediumint(9) NOT NULL AUTO_INCREMENT,
                          event_title tinytext NOT NULL,
                          event_image_path  varchar(1024),
                          PRIMARY KEY  (id)
                        ) $charset_collate;";

                require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
                dbDelta($sql);
        }

        public function drop_event_tables()
        {
                global $wpdb;
                $table_name = $wpdb->prefix . 'body_buster_events';
                $sql = "DROP TABLE IF EXISTS $table_name;";
                $wpdb->query($sql);
        }
}
