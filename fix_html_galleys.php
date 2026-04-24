<?php
$directory = '/home/zts5eyzr4hri/public_html/_journals/_files/journals/';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

$cssToInject = <<<EOT
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* CSS automatizado para correccion de scroll en moviles */
body { overflow-wrap: break-word; }
a { overflow-wrap: break-word; word-break: break-word; }
table { width: 100%; max-width: 100%; display: block; overflow-x: auto; -webkit-overflow-scrolling: touch; }
img, .jats-graphic { max-width: 100%; height: auto; }
</style>
EOT;

$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'html') {
        $content = file_get_contents($file->getPathname());

        // Solo modificamos si no tiene ya el viewport
        if (strpos($content, 'name="viewport"') === false) {
            $newContent = str_ireplace('<head>', "<head>\n" . $cssToInject, $content);
            if ($newContent !== $content) {
                file_put_contents($file->getPathname(), $newContent);
                echo "Modificado: " . $file->getFilename() . "\n";
                $count++;
            }
        }
    }
}
echo "---------------------------------\n";
echo "Proceso completado. Archivos HTML arreglados: " . $count . "\n";
?>