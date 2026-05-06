<?php

use App\Models\BookCollection;
use App\Helpers\CsvReader;
use App\Helpers\LibraryHelper;
use App\Helpers\ReportWriter;

require __DIR__ . '/vendor/autoload.php';

// Load books from CSV
$booksArray = CsvReader::load(__DIR__ . '/data/books.csv');

// Add to BookCollection
$collection = new BookCollection();
foreach ($booksArray as $book) {
    $collection->add($book);
}

// Filter available books (stock > 0)
$availableBooks = array_filter($collection->all(), fn($book) => $book->isAvailable());

// Sort by price (asc)
$sortedBooks = LibraryHelper::sortByPrice($availableBooks, 'asc');

// Write report to data/report.txt
ReportWriter::write($sortedBooks, __DIR__ . '/data/report.txt');