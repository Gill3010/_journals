<?php
require_once 'lib/pkp/includes/bootstrap.php';
try {
    $db = \Illuminate\Support\Facades\DB::connection();
    
    $tasks = $db->table('scheduled_tasks')->get();
    echo "Tasks programados registrados:\n";
    foreach ($tasks as $task) {
        echo "- {$task->class_name}: Última ejecución: " . ($task->last_run ?: 'Nunca') . "\n";
    }
    
    // Verificar si nuestro task está registrado
    $ourTask = $db->table('scheduled_tasks')
        ->where('class_name', 'APP\\plugins\\generic\\publicationCertificate\\tasks\\SendPublicationCertificates')
        ->first();
    
    if ($ourTask) {
        echo "\n✓ Nuestro task está registrado correctamente\n";
        echo "Última ejecución: " . ($ourTask->last_run ?: 'Nunca') . "\n";
    } else {
        echo "\n✗ Nuestro task NO está registrado\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
