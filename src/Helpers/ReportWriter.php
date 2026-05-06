<?php

namespace App\Helpers;

class ReportWriter
{
    /**
     * Write a plain-text report of books to a file.
     */
    public static function write(array $books, string $path): void
    {
        $handle = fopen($path, "w");
        if ($handle === false) {
            return;
        }

        foreach ($books as $book) {
            // Write each book's summary on a new line
            fwrite($handle, $book->summary() . PHP_EOL);
        }

        // Calculate total inventory value using LibraryHelper
        $totalValue = LibraryHelper::totalValue($books);
        
        // Append footer
        fwrite($handle, PHP_EOL . "Total inventory value: $" . number_format($totalValue, 2) . PHP_EOL);

        fclose($handle);
    }
}
