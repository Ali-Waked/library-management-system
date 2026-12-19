# Elancer Book Library (PHP)

A small PHP command-line project that loads book records from a CSV file, filters available books, sorts them by price, and generates a plain-text inventory report.

## Overview

This repository is a practice project (`myazji/elancer-book-lib`) focused on core PHP OOP and utility-style code organization. It reads book data from `data/books.csv`, builds a collection of `Book` objects, filters out unavailable books (`stock <= 0`), sorts the remaining books by price (ascending), and writes a summary report to `data/report.txt`.

## Features

- **CSV import**: Load book records from `data/books.csv` into typed `Book` objects.
- **Book model (OOP)**: `Book` entity with getters, availability check, checkout logic, and string summary output.
- **Collection management**: `BookCollection` for storing books, finding by ID, counting, and listing all entries.
- **Filtering & sorting utilities**:
  - Filter books by author
  - Search books by keyword (title/author)
  - Sort books by price (ascending/descending)
  - Calculate total inventory value
- **Discount support**: `Discountable` contract with `applyDiscount()` implemented by `Book`.
- **Timestamp trait**: `Timestampable` trait used by `Book` and `BookCollection` to track creation time.
- **Report generation**: Writes available/sorted book summaries and total inventory value to `data/report.txt`.

## Tech Stack

| Category | Technology |
|---|---|
| Language | PHP (Composer project; uses typed properties/methods) |
| Package Manager | Composer |
| Dependency | `nesbot/carbon` (`^3.11`) |
| Autoloading | PSR-4 (`App\` => `src/`) |
| Data Format | CSV input / plain-text report output |

> Note: `nesbot/carbon` is declared in `composer.json`. The current source files primarily use native PHP date/functions.

## Project Structure

```text
library-management-system/
├── data/
│   ├── books.csv          # Sample input data
│   └── report.txt         # Generated report (output)
├── src/
│   ├── Contracts/
│   │   └── Discountable.php
│   ├── Helpers/
│   │   ├── CsvReader.php      # Loads books from CSV
│   │   ├── LibraryHelper.php  # Filter/sort/search/value utilities
│   │   └── ReportWriter.php   # Writes report file
│   ├── Models/
│   │   ├── Book.php
│   │   └── BookCollection.php
│   └── Traits/
│       └── Timestampable.php
├── vendor/                # Composer dependencies (if installed)
├── composer.json
├── composer.lock
└── index.php              # Script entry point
```

## Requirements

- PHP 8.1+ recommended (compatible with modern typed syntax and Carbon v3)
- Composer

## Installation

1. Clone the repository and enter the project folder:

   ```bash
   git clone <repository-url>
   cd library-management-system
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

## Usage

Run the script from the project root:

```bash
php index.php
```

### What the script does (`index.php`)

1. Loads books from `data/books.csv`
2. Adds them to a `BookCollection`
3. Filters books where `stock > 0`
4. Sorts available books by price (ascending)
5. Writes the result to `data/report.txt`

## Input / Output

### Input (`data/books.csv`)

Expected CSV columns:

```csv
id,title,author,price,stock
```

### Output (`data/report.txt`)

The generated report contains:
- One line per available book (book summary)
- A final line with total inventory value

Example (based on the included sample data):

```text
[3] Neuromancer by William Gibson – $14.99 (5 in stock)
[5] The Moon is a Harsh Mistress by Robert Heinlein – $16 (10 in stock)
[1] Dune by Frank Herbert – $18.99 (3 in stock)

Total inventory value: $291.92
```

## Notes

- `LibraryHelper` includes additional utility methods (`filterByAuthor`, `searchByKeyword`, `formatTitle`) that are not currently wired into `index.php` but are available in the codebase.
- `index.php` uses hardcoded relative paths for input/output files.

## Contributing

Contributions are welcome. If you extend the project, consider adding:
- CLI arguments for input/output paths
- Automated tests
- Better error handling for invalid CSV rows

## License

No license file is included in this repository.
