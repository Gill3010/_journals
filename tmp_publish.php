<?php
require 'tools/bootstrap.php';
use APP\facades\Repo;
use Throwable;
$ids = [55,56,68];
foreach ($ids as $id) {
    $pub = Repo::publication()->get($id);
    if (!$pub) { echo "No existe publication $id\n"; continue; }
    echo "Antes - Pub $id status=".$pub->getData('status')."\n";
    try {
        Repo::publication()->publish($pub);
        $pub = Repo::publication()->get($id);
        echo "Publicado - Pub $id status=".$pub->getData('status')."\n";
    } catch (Throwable $e) {
        echo "Error publicando $id: ".$e->getMessage()."\n";
    }
}
