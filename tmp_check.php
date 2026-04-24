<?php
ini_set('display_errors', 1);
require 'tools/bootstrap.php';
use Illuminate\Support\Facades\DB;

$t = DB::table('scheduled_tasks')->where('class_name','LIKE','%SendPublicationCertificates%')->first();
if ($t) {
    echo "TASK class={$t->class_name}\nlast_run={$t->last_run}\nnext_run={$t->next_run}\n";
} else {
    echo "TASK not found\n";
}

$plugins = DB::table('plugin_settings')->where('setting_name','enabled')->where('setting_value','1')->pluck('plugin_name');
echo "ENABLED_Plugins:\n";
foreach ($plugins as $p) { echo " - $p\n"; }
