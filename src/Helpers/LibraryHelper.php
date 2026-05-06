<?php

namespace App\Helpers;

class LibraryHelper
{
    public static function formatTitle(string $title): string
    {
        $title = trim($title);
        $title = preg_replace('/\s+/', ' ', $title); // use regex for multiple spaces
        return ucwords(strtolower($title));
    }


    public static function filterByAuthor(array $books, string $author): array
    {
        return array_values(array_filter($books, function ($book) use ($author) {
            return strtolower($book->getAuthor()) === strtolower($author);
        }));
    }

    
    public static function sortByPrice(array $books, string $dir = 'asc'): array
    {
        usort($books, function ($a, $b) use ($dir) {
            if ($dir === 'desc') {
                return $b->getPrice() <=> $a->getPrice();
            }
            return $a->getPrice() <=> $b->getPrice();
        });

        return $books;
    }

    
    public static function totalValue(array $books): float
    {
        return array_reduce($books, function ($carry, $book) {
            return $carry + ($book->getPrice() * $book->getStock());
        }, 0.0);
    }


    public static function searchByKeyword(array $books, string $kw): array
    {
        $kw = strtolower($kw);
        return array_values(array_filter($books, function ($book) use ($kw) {
            return str_contains(strtolower($book->getTitle()), $kw) ||
                   str_contains(strtolower($book->getAuthor()), $kw);
        }));
    }
}
