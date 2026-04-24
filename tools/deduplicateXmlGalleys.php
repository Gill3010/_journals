<?php

/**
 * @file tools/deduplicateXmlGalleys.php
 *
 * Script para eliminar galeradas XML duplicadas en OJS.
 * Conserva la galerada con mayor tamaño de archivo y elimina el resto.
 * Usa las APIs oficiales de OJS para evitar referencias huérfanas.
 *
 * Uso: php tools/deduplicateXmlGalleys.php [--verbose] [--dry-run]
 */

require dirname(__FILE__) . '/bootstrap.php';

use APP\core\Application;
use APP\core\Services;
use APP\facades\Repo;
use Illuminate\Support\Facades\DB;
use PKP\config\Config;
use PKP\cliTool\CommandLineTool;
use PKP\db\DAORegistry;
use PKP\submissionFile\SubmissionFile;

class DeduplicateXmlGalleys extends CommandLineTool
{
    protected bool $verbose = false;
    protected bool $dryRun = false;

    public function __construct($argv = [])
    {
        parent::__construct($argv);
        if (in_array('--verbose', $this->argv) || in_array('-v', $this->argv)) {
            $this->verbose = true;
        }
        if (in_array('--dry-run', $this->argv)) {
            $this->dryRun = true;
        }
    }

    /**
     * Comprueba si una galerada es XML según la extensión del archivo o el MIME type
     */
    protected function isXmlGalley($galley): bool
    {
        $submissionFile = $galley->getFile();
        if (!$submissionFile || !$submissionFile->getData('fileId')) {
            return false;
        }
        $fileService = \APP\core\Services::get('file');
        $file = $fileService->get($submissionFile->getData('fileId'));
        if (!$file || !isset($file->path)) {
            return false;
        }
        $ext = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
        $mimetype = $file->mimetype ?? '';
        return $ext === 'xml' || in_array(strtolower($mimetype), ['text/xml', 'application/xml']);
    }

    /**
     * Indica si un submission file es XML (según el archivo en files)
     */
    protected function isXmlSubmissionFile($submissionFile): bool
    {
        if (!$submissionFile || !$submissionFile->getData('fileId')) {
            return false;
        }
        $fileService = \APP\core\Services::get('file');
        $file = $fileService->get($submissionFile->getData('fileId'));
        if (!$file || !isset($file->path)) {
            return false;
        }
        $ext = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
        $mimetype = $file->mimetype ?? '';
        return $ext === 'xml' || in_array(strtolower($mimetype), ['text/xml', 'application/xml']);
    }

    /**
     * Obtiene el tamaño en bytes del archivo de una galerada
     */
    protected function getGalleyFileSize($galley): int
    {
        $submissionFile = $galley->getFile();
        if (!$submissionFile || !$submissionFile->getData('fileId')) {
            return 0;
        }
        $fileService = \APP\core\Services::get('file');
        $file = $fileService->get($submissionFile->getData('fileId'));
        if (!$file || !isset($file->path)) {
            return 0;
        }
        try {
            return $fileService->fs->fileSize($file->path);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function execute(): void
    {
        echo "Iniciando deduplicación de galeradas XML...\n";
        if ($this->dryRun) {
            echo "[MODO DRY-RUN - No se eliminará nada]\n";
        }
        echo "\n";

        $journalDao = DAORegistry::getDAO('JournalDAO');
        $journalIterator = $journalDao->getAll(false);
        $journalIds = [];
        while ($journal = $journalIterator->next()) {
            $journalIds[] = $journal->getId();
        }

        if (empty($journalIds)) {
            echo "No se encontraron revistas.\n";
            return;
        }

        $submissions = Repo::submission()
            ->getCollector()
            ->filterByContextIds($journalIds)
            ->getMany();

        if ($this->verbose) {
            $subCount = 0;
            foreach ($submissions as $s) { $subCount++; }
            echo "Submissions encontrados: {$subCount}\n";
        }

        $totalDeleted = 0;
        $publicationsProcessed = 0;
        $orphanFilesDeleted = 0;
        $physicalFilesDeleted = 0;

        foreach ($submissions as $submission) {
            $currentPubId = $submission->getData('currentPublicationId');
            if (!$currentPubId) {
                continue;
            }
            $publication = Repo::publication()->get($currentPubId);
            if (!$publication) {
                continue;
            }

            $galleys = Repo::galley()
                ->getCollector()
                ->filterByPublicationIds([$publication->getId()])
                ->getMany()
                ->all();

            $xmlGalleys = [];
            foreach ($galleys as $galley) {
                if ($this->isXmlGalley($galley)) {
                    $xmlGalleys[] = $galley;
                }
            }

            if ($this->verbose && count($xmlGalleys) >= 1 && count($galleys) > 0) {
                $subId = $submission->getId();
                $xmlCount = count($xmlGalleys);
                $totalGalleys = count($galleys);
                echo "[DEBUG] Artículo #{$subId}: {$totalGalleys} galeradas, {$xmlCount} XML\n";
            }

            $submissionId = $submission->getId();
            $journalId = $submission->getData('contextId');
            $title = $publication->getLocalizedTitle();
            $titleShort = mb_substr($title, 0, 50) . (mb_strlen($title) > 50 ? '...' : '');
            $toKeep = null;

            // Fase 1: Eliminar galeradas XML duplicadas (conservar la de mayor tamaño)
            if (count($xmlGalleys) > 1) {
                usort($xmlGalleys, function ($a, $b) {
                    return $this->getGalleyFileSize($b) <=> $this->getGalleyFileSize($a);
                });
                $toKeep = array_shift($xmlGalleys);
                $toDelete = $xmlGalleys;

                echo "Artículo #{$submissionId} (Revista {$journalId}): \"{$titleShort}\"\n";
                echo "  - Conservando galley ID {$toKeep->getId()} (archivo más grande)\n";

                foreach ($toDelete as $galley) {
                    if ($this->dryRun) {
                        echo "  - [DRY-RUN] Se eliminaría galley ID {$galley->getId()}\n";
                        $totalDeleted++;
                    } else {
                        try {
                            Repo::galley()->delete($galley);
                            echo "  - Eliminada galley ID {$galley->getId()}\n";
                            $totalDeleted++;
                        } catch (\Throwable $e) {
                            echo "  - ERROR al eliminar galley ID {$galley->getId()}: {$e->getMessage()}\n";
                        }
                    }
                }
                $publicationsProcessed++;
            }

            // Fase 2: Eliminar submission files XML huérfanos (no vinculados a galerada)
            if (count($xmlGalleys) >= 1) {
                $keepSubmissionFileId = null;
                if (isset($toKeep)) {
                    $keepSubmissionFileId = $toKeep->getFile() ? $toKeep->getFile()->getId() : null;
                } else {
                    $keepSubmissionFileId = $xmlGalleys[0]->getFile() ? $xmlGalleys[0]->getFile()->getId() : null;
                }

                $allSubmissionFiles = Repo::submissionFile()
                    ->getCollector()
                    ->filterBySubmissionIds([$submissionId])
                    ->getMany();

                $printedHeader = $publicationsProcessed > 0 || $totalDeleted > 0;
                foreach ($allSubmissionFiles as $sf) {
                    if ($sf->getId() === $keepSubmissionFileId) {
                        continue;
                    }
                    if (!$this->isXmlSubmissionFile($sf)) {
                        continue;
                    }
                    if (!$printedHeader) {
                        echo "Artículo #{$submissionId} (Revista {$journalId}): \"{$titleShort}\"\n";
                        $printedHeader = true;
                    }
                    if ($this->dryRun) {
                        echo "  [DRY-RUN] Se eliminaría submission file XML huérfano ID {$sf->getId()}\n";
                        $orphanFilesDeleted++;
                    } else {
                        try {
                            Repo::submissionFile()->delete($sf);
                            echo "  - Eliminado submission file XML huérfano ID {$sf->getId()}\n";
                            $orphanFilesDeleted++;
                        } catch (\Throwable $e) {
                            echo "  - ERROR al eliminar submission file {$sf->getId()}: {$e->getMessage()}\n";
                        }
                    }
                }
                if ($printedHeader) {
                    echo "\n";
                }
            }

            // Fase 3: Eliminar archivos XML físicos duplicados en disco (revisiones o huérfanos)
            // También procesar artículos sin galerada XML pero con múltiples XML en disco
            $pathToKeep = null;
            if (count($xmlGalleys) >= 1 && $keepSubmissionFileId) {
                $keepFile = $xmlGalleys[0]->getFile();
                if (!isset($toKeep) && $keepFile) {
                    $keepFile = $xmlGalleys[0]->getFile();
                } elseif (isset($toKeep) && $toKeep && $toKeep->getFile()) {
                    $keepFile = $toKeep->getFile();
                }
                $pathToKeep = null;
                if ($keepFile && $keepFile->getData('fileId')) {
                    $f = Services::get('file')->get($keepFile->getData('fileId'));
                    $pathToKeep = $f->path ?? null;
                }
            }
            $filesDir = Config::getVar('files', 'files_dir');
            $articleRelPath = "journals/{$journalId}/articles/{$submissionId}/";
            $articleFullPath = rtrim($filesDir, '/') . '/' . $articleRelPath;
            if (is_dir($articleFullPath)) {
                $xmlFiles = glob($articleFullPath . '*.xml');
                if (count($xmlFiles) > 1) {
                    if (!$pathToKeep) {
                        $largestPath = null;
                        $largestSize = 0;
                        foreach ($xmlFiles as $fp) {
                            $sz = @filesize($fp);
                            if ($sz > $largestSize) {
                                $largestSize = $sz;
                                $largestPath = $articleRelPath . basename($fp);
                            }
                        }
                        $pathToKeep = $largestPath;
                    }
                }
                if ($pathToKeep && count($xmlFiles) > 1) {
                        $printedPh = $publicationsProcessed > 0 || $totalDeleted > 0 || $orphanFilesDeleted > 0;
                        foreach ($xmlFiles as $fullPath) {
                            $basename = basename($fullPath);
                            $relPath = $articleRelPath . $basename;
                            if ($relPath === $pathToKeep) {
                                continue;
                            }
                            $fileRow = DB::table('files')->where('path', $relPath)->first();
                            if ($fileRow) {
                                $fileId = $fileRow->file_id;
                                $sfIds = DB::table('submission_files')->where('file_id', $fileId)->pluck('submission_file_id')->toArray();
                                $sfIdsRev = DB::table('submission_file_revisions')->where('file_id', $fileId)->pluck('submission_file_id')->unique()->toArray();
                                $allSfIds = array_unique(array_merge($sfIds, $sfIdsRev));
                                $keepSfId = $keepSubmissionFileId ?? null;
                                $toDeleteSfIds = array_filter($allSfIds, fn($id) => $id != $keepSfId);
                                if (!empty($toDeleteSfIds)) {
                                    if (!$printedPh) {
                                        echo "Artículo #{$submissionId} (Revista {$journalId}): \"{$titleShort}\"\n";
                                        $printedPh = true;
                                    }
                                    foreach ($toDeleteSfIds as $sfId) {
                                        $sf = Repo::submissionFile()->get($sfId);
                                        if ($sf) {
                                            if ($this->dryRun) {
                                                echo "  [DRY-RUN] Se eliminaría submission file ID {$sfId} (archivo: {$basename})\n";
                                            } else {
                                                try {
                                                    Repo::submissionFile()->delete($sf);
                                                    echo "  - Eliminado submission file ID {$sfId} (archivo: {$basename})\n";
                                                } catch (\Throwable $e) {
                                                    echo "  - ERROR: {$e->getMessage()}\n";
                                                }
                                            }
                                            $physicalFilesDeleted++;
                                        }
                                    }
                                } else {
                                    if (!$printedPh) {
                                        echo "Artículo #{$submissionId} (Revista {$journalId}): \"{$titleShort}\"\n";
                                        $printedPh = true;
                                    }
                                    if ($this->dryRun) {
                                        echo "  [DRY-RUN] Se eliminaría archivo huérfano en disco: {$basename}\n";
                                        $physicalFilesDeleted++;
                                    } else {
                                        try {
                                            Services::get('file')->delete($fileId);
                                            echo "  - Eliminado archivo huérfano: {$basename}\n";
                                        } catch (\Throwable $e) {
                                            echo "  - ERROR eliminando {$basename}: {$e->getMessage()}\n";
                                        }
                                        $physicalFilesDeleted++;
                                    }
                                }
                            } else {
                                if (!$printedPh) {
                                    echo "Artículo #{$submissionId} (Revista {$journalId}): \"{$titleShort}\"\n";
                                }
                                if ($this->dryRun) {
                                    echo "  [DRY-RUN] Se eliminaría archivo huérfano en disco (sin registro DB): {$basename}\n";
                                    $physicalFilesDeleted++;
                                } else {
                                    if (@unlink($fullPath)) {
                                        echo "  - Eliminado archivo huérfano (sin DB): {$basename}\n";
                                        $physicalFilesDeleted++;
                                    }
                                }
                            }
                        }
                        if ($printedPh) {
                            echo "\n";
                        }
                }
            }
        }

        echo "---\n";
        echo "Proceso completado.\n";
        echo "Publicaciones con galeradas duplicadas procesadas: {$publicationsProcessed}\n";
        echo "Galeradas XML duplicadas eliminadas: {$totalDeleted}\n";
        echo "Submission files XML huérfanos eliminados: {$orphanFilesDeleted}\n";
        echo "Archivos XML físicos duplicados/huérfanos eliminados: {$physicalFilesDeleted}\n";
    }
}

$tool = new DeduplicateXmlGalleys($argv ?? []);
$tool->execute();
