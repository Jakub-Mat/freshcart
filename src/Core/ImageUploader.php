<?php

namespace App\Core;

use RuntimeException;

class ImageUploader
{
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB

    // povolené typy podle SKUTEČNÉHO obsahu souboru => přípona, kterou soubor dostane
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    // Uloží nahraný obrázek a vrátí název souboru. Při chybě vyhodí výjimku s českou hláškou.
    public static function save(array $file): string
    {
        // $_FILES může být podvržené (např. pole místo čísla), proto kontrola typů
        if (!is_int($file['error'] ?? null) || !is_string($file['tmp_name'] ?? null)) {
            throw new RuntimeException('Nahrání souboru se nezdařilo.');
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException('Obrázek je příliš velký (maximum jsou 2 MB).');
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Nahrání souboru se nezdařilo.');
        }
        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            throw new RuntimeException('Obrázek je příliš velký (maximum jsou 2 MB).');
        }

        // typ zjišťujeme z obsahu souboru, ne z jeho názvu ani z hlavičky od prohlížeče
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if ($mime === false || !isset(self::TYPES[$mime]) || getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Povolené jsou pouze obrázky JPG, PNG a WebP.');
        }

        $dir = self::dir();
        if (!is_dir($dir) || !is_writable($dir)) {
            throw new RuntimeException('Do složky pro obrázky nelze zapisovat.');
        }

        // vlastní náhodný název, přípona z whitelistu
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];

        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            throw new RuntimeException('Obrázek se nepodařilo uložit.');
        }

        return $name;
    }

    // Smaže soubor z disku (např. po nahrazení obrázku novým)
    public static function delete(string $filename): void
    {
        // basename zahodí případné "../" z cesty
        $path = self::dir() . basename($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }

    private static function dir(): string
    {
        return __DIR__ . '/../../uploads/';
    }
}