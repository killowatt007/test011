<?php

namespace BS\Modules\Core\app\Services;

use App\Exceptions\ParseFileException;
use BS\Modules\Core\app\Enums\ErrorSystemEnum;
use Illuminate\Http\UploadedFile;

class ParseTabularFileService
{
    private UploadedFile $file;

    public function __construct(UploadedFile $file) {
        $this->file = $file;
    }

    public function get(): array
    {
        try {
            $fileExtension = $this->file->getClientOriginalExtension();

            if (in_array(strtolower($fileExtension), ['txt', 'csv'])) {
                $raw = file_get_contents($this->file->getRealPath());

                if (!mb_check_encoding($raw, 'UTF-8')) {
                    $utf8 = iconv('Windows-1251', 'UTF-8//IGNORE', $raw);
                    file_put_contents($this->file->getRealPath(), $utf8);
                }
            }

            $rows = [];
            if (($handle = fopen($this->file->getRealPath(), "r")) !== false) {
                while (($data = fgetcsv($handle, 1000, ";")) !== false) { // ; или ,
                    $rows[] = $data;
                }
                fclose($handle);
            }

            return $rows;
        }
        catch (\Throwable $e) {
            throw new ParseFileException([ErrorSystemEnum::ParseFileTabular, $this->file->getClientOriginalName()], $e);
        }
    }
}
