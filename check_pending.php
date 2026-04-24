<?php
require_once 'lib/pkp/includes/bootstrap.php';
try {
    $db = \Illuminate\Support\Facades\DB::connection();
    echo "Conexión a BD exitosa\n";
    
    $pending = $db->table('publication_certificates_pending')->count();
    echo "Registros pendientes: $pending\n";
    
    if ($pending > 0) {
        $records = $db->table('publication_certificates_pending')->get();
        foreach ($records as $record) {
            echo "ID: {$record->publication_id}, Context: {$record->context_id}, Created: {$record->created_at}\n";
        }
    }
    
    // También verificar jobs
    $jobs = $db->table('jobs')->count();
    echo "Jobs en cola: $jobs\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
Que 