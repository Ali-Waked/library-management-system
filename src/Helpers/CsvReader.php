<?php

namespace App\Helpers;

use App\Models\Book;

class CsvReader
{
    public static function load(string $path): array
    {
        if (!file_exists($path)) {
            return [];
        }

        $books = [];
        if (($handle = fopen($path, "r")) !== false) {
            // Skip header row
            fgetcsv($handle);

            while (($data = fgetcsv($handle)) !== false) {
                // Format: id,title,author,price,stock
                if (count($data) === 5) {
                    $books[] = new Book(
                        (int)$data[0],
                        $data[1],
                        $data[2],
                        (float)$data[3],
                        (int)$data[4]
                    );
                }
            }
            fclose($handle);
        }

        return $books;
    }
}
