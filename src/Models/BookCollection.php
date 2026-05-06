<?php
namespace App\Models;

use App\Traits\Timestampable;

class BookCollection{
    use Timestampable;

    private array $books = [];

    public function __construct() {
        $this->initTimestamps();
    }

    public function add(Book $book): self {
        $this->books[] = $book;
        return $this;
    }

    // may return book and may not
    public function findById(int $id): ?Book {
        foreach ($this->books as $book) {
            if ($book->getId() === $id) {
                return $book;
            }
        }
        return null;
    }

    public function count(): int {
        return count($this->books);
    }

    // loop over books then get the summary
    public function __toString(): string {
        // $books = array_map(fn(Book $book) => $book->summary(), $this->books);
        $books = array_map(fn(Book $book) => (string) $book, $this->books);
        return (implode("\n", $books));
    }

    public function all(): array {
        return $this->books;
    }

}



