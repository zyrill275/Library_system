<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $shelves = [
            'Filipiniana' => [['Noli Me Tangere', 'Jose Rizal', 1887], ['El Filibusterismo', 'Jose Rizal', 1891], ['Florante at Laura', 'Francisco Balagtas', 1838], ['Banaag at Sikat', 'Lope K. Santos', 1906], ['Dekada 70', 'Lualhati Bautista', 1983], ['America Is in the Heart', 'Carlos Bulosan', 1946]],
            'Fiction' => [['Pride and Prejudice', 'Jane Austen', 1813], ['Frankenstein', 'Mary Shelley', 1818], ['Moby-Dick', 'Herman Melville', 1851], ['Dracula', 'Bram Stoker', 1897], ['Little Women', 'Louisa May Alcott', 1868], ['The Great Gatsby', 'F. Scott Fitzgerald', 1925]],
            'Reference' => [['The Elements of Style', 'William Strunk Jr.', 1918], ['On the Origin of Species', 'Charles Darwin', 1859], ["Gray's Anatomy", 'Henry Gray', 1858]],
            'Science' => [['A Brief History of Time', 'Stephen Hawking', 1988], ['Cosmos', 'Carl Sagan', 1980]],
            'Technology' => [['Clean Code', 'Robert C. Martin', 2008], ['The Pragmatic Programmer', 'Andrew Hunt', 1999]],
        ];

        foreach ($shelves as $name => $books) {
            $category = Category::firstOrCreate(['name' => $name]);
            foreach ($books as [$title, $author, $year]) {
                Book::updateOrCreate(['title' => $title], ['author' => $author, 'year' => $year, 'category_id' => $category->id]);
            }
        }
    }
}
