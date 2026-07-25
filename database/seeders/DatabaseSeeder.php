<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::firstOrCreate(
            ['email' => 'admin@email.com'],
            [
                'name' => 'Admin Perpustakaan',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Seed Member User
        User::firstOrCreate(
            ['email' => 'member@email.com'],
            [
                'name' => 'Member Perpustakaan',
                'username' => 'member',
                'password' => Hash::make('password123'),
                'role' => 'member',
            ]
        );

        // 3. Define 10 Categories
        $categoriesData = [
            ['name' => 'Fiksi Indonesia - Klasik & Sastra', 'slug' => 'fiksi-indonesia-klasik-sastra'],
            ['name' => 'Fiksi Indonesia - Populer & Drama', 'slug' => 'fiksi-indonesia-populer-drama'],
            ['name' => 'Fiksi Dunia - Klasik', 'slug' => 'fiksi-dunia-klasik'],
            ['name' => 'Fiksi Dunia - Modern & Populer', 'slug' => 'fiksi-dunia-modern-populer'],
            ['name' => 'Fiksi Dunia - Misteri & Thriller', 'slug' => 'fiksi-dunia-misteri-thriller'],
            ['name' => 'Pengembangan Diri & Psikologi', 'slug' => 'pengembangan-diri-psikologi'],
            ['name' => 'Bisnis, Finansial & Produktivitas', 'slug' => 'bisnis-finansial-produktivitas'],
            ['name' => 'Sejarah, Sains & Sains Populer', 'slug' => 'sejarah-sains-sains-populer'],
            ['name' => 'Biografi, Memoir & Humaniora', 'slug' => 'biografi-memoir-humaniora'],
            ['name' => 'Fantasi & Sci-Fi Klasik', 'slug' => 'fantasi-sci-fi-klasik'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name']]
            );
        }

        // 4. Define 100 Books
        $booksData = [
            // Category 1: Fiksi Indonesia - Klasik & Sastra
            'fiksi-indonesia-klasik-sastra' => [
                ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'year' => 1980],
                ['title' => 'Anak Semua Bangsa', 'author' => 'Pramoedya Ananta Toer', 'year' => 1981],
                ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'year' => 2005],
                ['title' => 'Cantik Itu Luka', 'author' => 'Eka Kurniawan', 'year' => 2002],
                ['title' => 'Lelaki Harimau', 'author' => 'Eka Kurniawan', 'year' => 2004],
                ['title' => 'Ronggeng Dukuh Paruk', 'author' => 'Ahmad Tohari', 'year' => 1982],
                ['title' => 'Saman', 'author' => 'Ayu Utami', 'year' => 1998],
                ['title' => 'Tenggelamnya Kapal Van der Wijck', 'author' => 'Buya Hamka', 'year' => 1938],
                ['title' => 'Salah Asuhan', 'author' => 'Abdoel Muis', 'year' => 1928],
                ['title' => 'Gadis Kretek', 'author' => 'Ratih Kumala', 'year' => 2012],
            ],

            // Category 2: Fiksi Indonesia - Populer & Drama
            'fiksi-indonesia-populer-drama' => [
                ['title' => 'Laut Bercerita', 'author' => 'Leila S. Chudori', 'year' => 2017],
                ['title' => 'Pulang', 'author' => 'Leila S. Chudori', 'year' => 2012],
                ['title' => 'Hujan', 'author' => 'Tere Liye', 'year' => 2016],
                ['title' => 'Bumi', 'author' => 'Tere Liye', 'year' => 2014],
                ['title' => 'Perahu Kertas', 'author' => 'Dee Lestari', 'year' => 2009],
                ['title' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'author' => 'Dee Lestari', 'year' => 2001],
                ['title' => 'Selamat Tinggal', 'author' => 'Tere Liye', 'year' => 2020],
                ['title' => 'Segi Tiga', 'author' => 'Reda Gaudiamo', 'year' => 2020],
                ['title' => 'Segaris Cantik yang Luka', 'author' => 'Sapardi Djoko Damono', 'year' => 2019],
                ['title' => 'Tiga Dalam Satu', 'author' => 'Sapardi Djoko Damono', 'year' => 2020],
            ],

            // Category 3: Fiksi Dunia - Klasik
            'fiksi-dunia-klasik' => [
                ['title' => '1984', 'author' => 'George Orwell', 'year' => 1949],
                ['title' => 'Animal Farm', 'author' => 'George Orwell', 'year' => 1945],
                ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'year' => 1960],
                ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'year' => 1925],
                ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'year' => 1813],
                ['title' => 'Crime and Punishment', 'author' => 'Fyodor Dostoevsky', 'year' => 1866],
                ['title' => 'The Count of Monte Cristo', 'author' => 'Alexandre Dumas', 'year' => 1844],
                ['title' => 'One Hundred Years of Solitude', 'author' => 'Gabriel García Márquez', 'year' => 1967],
                ['title' => 'The Catcher in the Rye', 'author' => 'J.D. Salinger', 'year' => 1951],
                ['title' => 'Les Misérables', 'author' => 'Victor Hugo', 'year' => 1862],
            ],

            // Category 4: Fiksi Dunia - Modern & Populer
            'fiksi-dunia-modern-populer' => [
                ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'year' => 1988],
                ['title' => 'Kite Runner', 'author' => 'Khaled Hosseini', 'year' => 2003],
                ['title' => 'A Thousand Splendid Suns', 'author' => 'Khaled Hosseini', 'year' => 2007],
                ['title' => 'Life of Pi', 'author' => 'Yann Martel', 'year' => 2001],
                ['title' => 'Norwegian Wood', 'author' => 'Haruki Murakami', 'year' => 1987],
                ['title' => 'Kafka on the Shore', 'author' => 'Haruki Murakami', 'year' => 2002],
                ['title' => 'Days at the Morisaki Bookshop', 'author' => 'Satoshi Yagisawa', 'year' => 2009],
                ['title' => 'Before the Coffee Gets Cold', 'author' => 'Toshikazu Kawaguchi', 'year' => 2015],
                ['title' => 'The Midnight Library', 'author' => 'Matt Haig', 'year' => 2020],
                ['title' => 'Almond', 'author' => 'Sohn Won-pyung', 'year' => 2017],
            ],

            // Category 5: Fiksi Dunia - Misteri & Thriller
            'fiksi-dunia-misteri-thriller' => [
                ['title' => 'The Da Vinci Code', 'author' => 'Dan Brown', 'year' => 2003],
                ['title' => 'Angels & Demons', 'author' => 'Dan Brown', 'year' => 2000],
                ['title' => 'And Then There Were None', 'author' => 'Agatha Christie', 'year' => 1939],
                ['title' => 'Murder on the Orient Express', 'author' => 'Agatha Christie', 'year' => 1934],
                ['title' => 'Sherlock Holmes: A Study in Scarlet', 'author' => 'Arthur Conan Doyle', 'year' => 1887],
                ['title' => 'Gone Girl', 'author' => 'Gillian Flynn', 'year' => 2012],
                ['title' => 'The Silent Patient', 'author' => 'Alex Michaelides', 'year' => 2019],
                ['title' => 'The Devotion of Suspect X', 'author' => 'Keigo Higashino', 'year' => 2005],
                ['title' => 'Malice', 'author' => 'Keigo Higashino', 'year' => 2001],
                ['title' => 'The Girl with the Dragon Tattoo', 'author' => 'Stieg Larsson', 'year' => 2005],
            ],

            // Category 6: Pengembangan Diri & Psikologi
            'pengembangan-diri-psikologi' => [
                ['title' => 'Atomic Habits', 'author' => 'James Clear', 'year' => 2018],
                ['title' => 'Psychology of Money', 'author' => 'Morgan Housel', 'year' => 2020],
                ['title' => 'The Subtle Art of Not Giving a F*ck', 'author' => 'Mark Manson', 'year' => 2016],
                ['title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'year' => 2018],
                ['title' => 'How to Win Friends and Influence People', 'author' => 'Dale Carnegie', 'year' => 1936],
                ['title' => 'Mindset: The New Psychology of Success', 'author' => 'Carol S. Dweck', 'year' => 2006],
                ['title' => 'Ikigai', 'author' => 'Héctor García & Francesc Miralles', 'year' => 2016],
                ['title' => 'Grit', 'author' => 'Angela Duckworth', 'year' => 2016],
                ['title' => 'Deep Work', 'author' => 'Cal Newport', 'year' => 2016],
                ['title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'year' => 2011],
                ['title' => 'Essentialism', 'author' => 'Greg McKeown', 'year' => 2014],
                ['title' => 'The 7 Habits of Highly Effective People', 'author' => 'Stephen R. Covey', 'year' => 1989],
                ['title' => 'Bicara Itu Ada Seninya', 'author' => 'Oh Su Hyang', 'year' => 2015],
                ['title' => 'Berani Tidak Disukai', 'author' => 'Ichiro Kishimi & Fumitake Koga', 'year' => 2013],
                ['title' => 'Show Your Work!', 'author' => 'Austin Kleon', 'year' => 2014],
            ],

            // Category 7: Bisnis, Finansial & Produktivitas
            'bisnis-finansial-produktivitas' => [
                ['title' => 'Rich Dad Poor Dad', 'author' => 'Robert T. Kiyosaki', 'year' => 1997],
                ['title' => 'The Intelligent Investor', 'author' => 'Benjamin Graham', 'year' => 1949],
                ['title' => 'Zero to One', 'author' => 'Peter Thiel', 'year' => 2014],
                ['title' => 'Company of One', 'author' => 'Paul Jarvis', 'year' => 2019],
                ['title' => 'The Lean Startup', 'author' => 'Eric Ries', 'year' => 2011],
                ['title' => 'Shoe Dog', 'author' => 'Phil Knight', 'year' => 2016],
                ['title' => 'Principles', 'author' => 'Ray Dalio', 'year' => 2017],
                ['title' => 'Start with Why', 'author' => 'Simon Sinek', 'year' => 2009],
                ['title' => 'The Personal MBA', 'author' => 'Josh Kaufman', 'year' => 2010],
                ['title' => 'Almanack of Naval Ravikant', 'author' => 'Eric Jorgenson', 'year' => 2020],
            ],

            // Category 8: Sejarah, Sains & Sains Populer
            'sejarah-sains-sains-populer' => [
                ['title' => 'Sapiens: A Brief History of Humankind', 'author' => 'Yuval Noah Harari', 'year' => 2011],
                ['title' => 'Homo Deus', 'author' => 'Yuval Noah Harari', 'year' => 2015],
                ['title' => '21 Lessons for the 21st Century', 'author' => 'Yuval Noah Harari', 'year' => 2018],
                ['title' => 'Cosmos', 'author' => 'Carl Sagan', 'year' => 1980],
                ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'year' => 1988],
                ['title' => 'Guns, Germs, and Steel', 'author' => 'Jared Diamond', 'year' => 1997],
                ['title' => 'Outliers', 'author' => 'Malcolm Gladwell', 'year' => 2008],
                ['title' => 'Blink', 'author' => 'Malcolm Gladwell', 'year' => 2005],
                ['title' => 'Factfulness', 'author' => 'Hans Rosling', 'year' => 2018],
                ['title' => 'Man’s Search for Meaning', 'author' => 'Viktor E. Frankl', 'year' => 1946],
            ],

            // Category 9: Biografi, Memoir & Humaniora
            'biografi-memoir-humaniora' => [
                ['title' => 'Educated', 'author' => 'Tara Westover', 'year' => 2018],
                ['title' => 'When Breath Becomes Air', 'author' => 'Paul Kalanithi', 'year' => 2016],
                ['title' => 'Becoming', 'author' => 'Michelle Obama', 'year' => 2018],
                ['title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'year' => 2011],
                ['title' => 'Elon Musk', 'author' => 'Walter Isaacson', 'year' => 2023],
                ['title' => 'The Diary of a Young Girl', 'author' => 'Anne Frank', 'year' => 1947],
                ['title' => 'I Am Malala', 'author' => 'Malala Yousafzai', 'year' => 2013],
                ['title' => 'Sejarah Dunia yang Disembunyikan', 'author' => 'Jonathan Black', 'year' => 2007],
                ['title' => 'Madilog', 'author' => 'Tan Malaka', 'year' => 1943],
                ['title' => 'Catatan Seorang Demonstran', 'author' => 'Soe Hok Gie', 'year' => 1983],
            ],

            // Category 10: Fantasi & Sci-Fi Klasik
            'fantasi-sci-fi-klasik' => [
                ['title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'year' => 1937],
                ['title' => 'The Lord of the Rings: The Fellowship of the Ring', 'author' => 'J.R.R. Tolkien', 'year' => 1954],
                ['title' => 'Harry Potter and the Sorcerer\'s Stone', 'author' => 'J.K. Rowling', 'year' => 1997],
                ['title' => 'Dune', 'author' => 'Frank Herbert', 'year' => 1965],
                ['title' => 'Ender\'s Game', 'author' => 'Orson Scott Card', 'year' => 1985],
            ],
        ];

        // Seed Books
        $index = 1;
        foreach ($booksData as $categorySlug => $books) {
            $category = $categories[$categorySlug];
            foreach ($books as $book) {
                // Generate a unique ISBN pattern: 978-602-000-000-0 with our index
                $isbn = '978-602-' . sprintf('%03d', $index) . '-' . sprintf('%04d', $book['year']) . '-' . ($index % 10);
                
                Book::firstOrCreate(
                    ['isbn' => $isbn],
                    [
                        'title' => $book['title'],
                        'author' => $book['author'],
                        'year_published' => $book['year'],
                        'quantity_available' => 5,
                        'category_id' => $category->id,
                    ]
                );
                $index++;
            }
        }
    }
}
