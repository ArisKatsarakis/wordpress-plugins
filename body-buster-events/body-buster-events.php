<?php
/*
* Plugin Name: Body Busters Slider
* Author: Zaxarias Katsarakis
* */

class BodyBustersPlugin
{
        function __construct()
        {
                add_action('init', array($this, 'activate'));
        }

        function activate()
        {
                require(__DIR__ . '/includes/body-buster-activator.php');
                $activator = new BodyBusterActivator();
                $activator->activate();
                flush_rewrite_rules();
        }

        function deactivate()
        {
                require(__DIR__ . '/includes/body-buster-deactivator.php');
                $deactivator = new Body_Buster_Deactivator();
                $deactivator->deactivate();
                flush_rewrite_rules();
        }
}

if (class_exists('BodyBustersPlugin')) {
        $bodyBusters  = new BodyBustersPlugin();
}

register_activation_hook(__FILE__, array($bodyBusters, 'activate'));
register_deactivation_hook(__FILE__, array($bodyBusters, 'deactivate'));
