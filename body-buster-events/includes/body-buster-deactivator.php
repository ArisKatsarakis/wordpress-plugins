<?php
class Body_Buster_Deactivator
{
        public static function deactivate()
        {
                /**
                 *
                 * 1. Delete all posts created without deleting the images if possible.
                 * 2. Unregister the admin page
                 *
                 * */
                error_log("deactivating body busters pluggin");
                require_once(__DIR__ . '/../model/body-busters-events-tables.php');
                $tableCreator = new BodyBustersTableCreator();
                $tableCreator->drop_event_tables();
        }
}
