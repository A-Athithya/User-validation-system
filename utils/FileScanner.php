<?php
namespace Utils;

class FileScanner
{
    public static function scan($path)
    {
        $items = scandir($path);

        $folders = [];
        $files = [];

        foreach ($items as $item) {
            if ($item == '.' || $item == '..') continue;

            $fullPath = $path . DIRECTORY_SEPARATOR . $item;

            if (is_dir($fullPath)) {
                $folders[] = $fullPath;
            } else {
                $files[] = $fullPath;
            }
        }

        foreach ($folders as $folder) {
            echo "Folder : $folder<br>";
            self::scan($folder);
        }

        foreach ($files as $file) {
            echo "File   : $file<br>";
        }
    }
}
?>