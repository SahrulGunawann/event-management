<?php
$dry = in_array('--dry', $argv);
$root = realpath(__DIR__ . '/../');
if (!$root) {
    echo "Cannot determine project root\n";
    exit(1);
}

$excludePatterns = [
    DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR,
    DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR,
    DIRECTORY_SEPARATOR . '.git' . DIRECTORY_SEPARATOR,
    DIRECTORY_SEPARATOR . 'node_modules' . DIRECTORY_SEPARATOR,
    DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR
];

$backupDir = __DIR__ . '/strip_backup_' . date('Ymd_His');
$filesChanged = 0;
$filesScanned = 0;

function shouldExclude(string $path, array $patterns): bool {
    foreach ($patterns as $p) {
        if (strpos($path, $p) !== false) return true;
    }
    return false;
}

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($it as $f) {
    if (!$f->isFile()) continue;
    $file = $f->getPathname();
    
    if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php') continue;
    
    if (shouldExclude($file, $excludePatterns)) continue;

    $filesScanned++;
    $orig = file_get_contents($file);
    if ($orig === false) continue;

    
    $tokens = @token_get_all($orig);
    if ($tokens === false) continue;

    $out = '';
    foreach ($tokens as $t) {
        if (is_array($t)) {
            $id = $t[0];
            $text = $t[1];
            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                
                $lines = substr_count($text, "\n");
                if ($lines > 0) {
                    $out .= str_repeat("\n", $lines);
                }
                
                continue;
            }
            $out .= $text;
        } else {
            $out .= $t;
        }
    }
    
    if ($out !== $orig) {
        $filesChanged++;
        if ($dry) {
            echo "[DRY] Would modify: $file\n";
        } else {
            if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);
            $rel = substr($file, strlen($root) + 1);
            $backupPath = $backupDir . DIRECTORY_SEPARATOR . str_replace(DIRECTORY_SEPARATOR, '__', $rel) . '.bak';
            file_put_contents($backupPath, $orig);
            file_put_contents($file, $out);
            echo "Modified: $file (backup: $backupPath)\n";
        }
    }
}

echo "Scanned: $filesScanned files. Changed: $filesChanged files." . PHP_EOL;
if (!$dry && $filesChanged > 0) {
    echo "Backups stored in: $backupDir" . PHP_EOL;
}

return 0;