<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a default User for logging in easily
        User::updateOrCreate(
            ['email' => 'admin@quiz.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // 2. Define Quiz Data Structure
        $quizData = [
            [
                'category' => [
                    'name' => 'Web Development',
                    'slug' => 'web-dev',
                    'description' => 'Master Frontend and Backend concepts like HTML, CSS, JavaScript, PHP, and Laravel.',
                    'icon' => 'code'
                ],
                'questions' => [
                    [
                        'text' => 'Which language is used for styling web pages?',
                        'explanation' => 'CSS (Cascading Style Sheets) is the standard style sheet language used for describing the presentation of a document written in HTML.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'CSS', 'is_correct' => true],
                            ['text' => 'HTML', 'is_correct' => false],
                            ['text' => 'PHP', 'is_correct' => false],
                            ['text' => 'XML', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which HTML tag is used to define an internal style sheet?',
                        'explanation' => 'The <style> element is used to define internal CSS styling details for an HTML document.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => '<style>', 'is_correct' => true],
                            ['text' => '<script>', 'is_correct' => false],
                            ['text' => '<css>', 'is_correct' => false],
                            ['text' => '<link>', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the default port for local development in Laravel\'s artisan serve command?',
                        'explanation' => 'php artisan serve starts a development server on port 8000 by default.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => '8000', 'is_correct' => true],
                            ['text' => '8080', 'is_correct' => false],
                            ['text' => '3000', 'is_correct' => false],
                            ['text' => '9000', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which CSS property is used to change the text color of an element?',
                        'explanation' => 'The color property specifies the color of text in CSS.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'color', 'is_correct' => true],
                            ['text' => 'text-color', 'is_correct' => false],
                            ['text' => 'font-color', 'is_correct' => false],
                            ['text' => 'background-color', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What does MVC stand for in Laravel?',
                        'explanation' => 'MVC stands for Model-View-Controller, which is a software architectural pattern that separates an application into three main logical components.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Model-View-Controller', 'is_correct' => true],
                            ['text' => 'Main-View-Core', 'is_correct' => false],
                            ['text' => 'Model-Value-Controller', 'is_correct' => false],
                            ['text' => 'Model-View-Component', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which HTTP status code represents an "Internal Server Error"?',
                        'explanation' => 'The 500 Internal Server Error status code indicates that the server encountered an unexpected condition that prevented it from fulfilling the request.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => '500', 'is_correct' => true],
                            ['text' => '404', 'is_correct' => false],
                            ['text' => '403', 'is_correct' => false],
                            ['text' => '503', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What does API stand for in software engineering?',
                        'explanation' => 'An Application Programming Interface (API) is a set of rules that allows different software applications to communicate with each other.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Application Programming Interface', 'is_correct' => true],
                            ['text' => 'Application Protocol Integration', 'is_correct' => false],
                            ['text' => 'Automated Program Interface', 'is_correct' => false],
                            ['text' => 'Advanced Programming Integration', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In Laravel, what is the purpose of Middleware?',
                        'explanation' => 'Middleware provides a convenient mechanism for inspecting and filtering HTTP requests entering your application.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Filtering HTTP requests entering the application', 'is_correct' => true],
                            ['text' => 'Connecting to database storage engines', 'is_correct' => false],
                            ['text' => 'Rendering user templates on the frontend', 'is_correct' => false],
                            ['text' => 'Compiling assets like Javascript and CSS', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In JavaScript, what is a "closure"?',
                        'explanation' => 'A closure is the combination of a function bundled together with references to its surrounding state (the lexical environment), allowing access to outer scope variables even after the outer function has finished executing.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'A function that retains access to its outer lexical scope', 'is_correct' => true],
                            ['text' => 'A method to safely close browser tabs and clear cache', 'is_correct' => false],
                            ['text' => 'A way to delete unused memory in JS engine', 'is_correct' => false],
                            ['text' => 'An encryption key wrapper for database connections', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In Laravel, which relationship method is used to define a polymorphic one-to-many association?',
                        'explanation' => 'morphMany() is used to define a polymorphic one-to-many relationship, letting a single target model associate with multiple different model types on the same database structure.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'morphMany()', 'is_correct' => true],
                            ['text' => 'hasMany()', 'is_correct' => false],
                            ['text' => 'morphTo()', 'is_correct' => false],
                            ['text' => 'belongsToMany()', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the purpose of the "use strict" directive in JavaScript?',
                        'explanation' => '"use strict" eliminates some JavaScript silent errors by changing them to throw errors, and fixes mistakes that make it difficult for engines to optimize.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'It enforces stricter parsing and error handling at runtime', 'is_correct' => true],
                            ['text' => 'It runs the code inside a virtual sandboxed thread', 'is_correct' => false],
                            ['text' => 'It loads external dependencies strictly synchronously', 'is_correct' => false],
                            ['text' => 'It compiles client-side scripts to raw machine instructions', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In Laravel Eloquent, how does eager loading differ from lazy loading?',
                        'explanation' => 'Eager loading uses the "with" method to fetch relations alongside the parent models upfront, preventing N+1 database queries.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Eager loading loads related models using separate queries upfront, preventing N+1 queries', 'is_correct' => true],
                            ['text' => 'Lazy loading stores relation queries in local memory cache forever', 'is_correct' => false],
                            ['text' => 'Eager loading is only used for one-to-one relationships', 'is_correct' => false],
                            ['text' => 'Lazy loading runs asynchronous fetches in background node processes', 'is_correct' => false],
                        ]
                    ]
                ]
            ],
            [
                'category' => [
                    'name' => 'Science & Space',
                    'slug' => 'science-space',
                    'description' => 'Explore the mysteries of the Universe, physics, chemistry, and astronomical events.',
                    'icon' => 'planet'
                ],
                'questions' => [
                    [
                        'text' => 'Which planet in our solar system is known as the Red Planet?',
                        'explanation' => 'Mars is known as the Red Planet due to iron oxide (rust) on its surface, which gives it a reddish appearance.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Mars', 'is_correct' => true],
                            ['text' => 'Venus', 'is_correct' => false],
                            ['text' => 'Jupiter', 'is_correct' => false],
                            ['text' => 'Mercury', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the chemical symbol for Water?',
                        'explanation' => 'Water is composed of two hydrogen atoms bound to a single oxygen atom, represented by the chemical formula H2O.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'H2O', 'is_correct' => true],
                            ['text' => 'CO2', 'is_correct' => false],
                            ['text' => 'O2', 'is_correct' => false],
                            ['text' => 'NaCl', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which gas do plants absorb from the atmosphere for photosynthesis?',
                        'explanation' => 'Plants absorb carbon dioxide (CO2) and release oxygen (O2) during photosynthesis.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Carbon Dioxide', 'is_correct' => true],
                            ['text' => 'Oxygen', 'is_correct' => false],
                            ['text' => 'Nitrogen', 'is_correct' => false],
                            ['text' => 'Helium', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which celestial body is at the center of our solar system?',
                        'explanation' => 'The Sun is the star at the center of our Solar System, around which all planets orbit.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'The Sun', 'is_correct' => true],
                            ['text' => 'The Moon', 'is_correct' => false],
                            ['text' => 'Jupiter', 'is_correct' => false],
                            ['text' => 'Alpha Centauri', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the approximate speed of light in a vacuum?',
                        'explanation' => 'The speed of light in a vacuum is approximately 299,792 kilometers per second, which is commonly rounded to 300,000 km/s.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => '300,000 km/s', 'is_correct' => true],
                            ['text' => '150,000 km/s', 'is_correct' => false],
                            ['text' => '500,000 km/s', 'is_correct' => false],
                            ['text' => '1,000,000 km/s', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which element is the most abundant in the Earth\'s atmosphere?',
                        'explanation' => 'Nitrogen is the most abundant gas in Earth\'s atmosphere, making up approximately 78% of the air we breathe.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Nitrogen', 'is_correct' => true],
                            ['text' => 'Oxygen', 'is_correct' => false],
                            ['text' => 'Carbon Dioxide', 'is_correct' => false],
                            ['text' => 'Hydrogen', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which planet is known as the hottest planet in our solar system?',
                        'explanation' => 'Venus is the hottest planet in our solar system due to its thick atmosphere trapping heat in a runaway greenhouse effect.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Venus', 'is_correct' => true],
                            ['text' => 'Mercury', 'is_correct' => false],
                            ['text' => 'Mars', 'is_correct' => false],
                            ['text' => 'Jupiter', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the chemical symbol for Gold?',
                        'explanation' => 'The chemical symbol for gold is Au, coming from the Latin word "aurum", meaning shining dawn.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Au', 'is_correct' => true],
                            ['text' => 'Ag', 'is_correct' => false],
                            ['text' => 'Fe', 'is_correct' => false],
                            ['text' => 'Gd', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What elementary particles make up a proton?',
                        'explanation' => 'A proton is composed of three valence quarks: two up quarks and one down quark, held together by the strong nuclear force.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Two up quarks and one down quark', 'is_correct' => true],
                            ['text' => 'Two down quarks and one up quark', 'is_correct' => false],
                            ['text' => 'Three up quarks', 'is_correct' => false],
                            ['text' => 'Three electrons', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the term for a collapsed star with a gravity field so strong that even light cannot escape?',
                        'explanation' => 'A black hole is formed when a massive star collapses under gravity, creating a spacetime curvature where gravity is infinite at the singularity.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Black Hole', 'is_correct' => true],
                            ['text' => 'Neutron Star', 'is_correct' => false],
                            ['text' => 'White Dwarf', 'is_correct' => false],
                            ['text' => 'Red Giant', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the name of the theory that describes the behavior of matter and energy at the atomic and subatomic level?',
                        'explanation' => 'Quantum Mechanics is the branch of physics that deals with physical phenomena at nanoscopic scales, where classical mechanics fails.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Quantum Mechanics', 'is_correct' => true],
                            ['text' => 'General Relativity', 'is_correct' => false],
                            ['text' => 'String Theory', 'is_correct' => false],
                            ['text' => 'Thermodynamics', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'How long does it take light from the Sun to reach the Earth?',
                        'explanation' => 'Light travels at about 300,000 km/s. Since the distance from the Sun to the Earth is roughly 150 million kilometers, it takes about 8 minutes and 20 seconds.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'About 8 minutes and 20 seconds', 'is_correct' => true],
                            ['text' => 'About 1 minute and 30 seconds', 'is_correct' => false],
                            ['text' => 'About 24 minutes', 'is_correct' => false],
                            ['text' => 'Instantaneously', 'is_correct' => false],
                        ]
                    ]
                ]
            ],
            [
                'category' => [
                    'name' => 'World History',
                    'slug' => 'history',
                    'description' => 'Test your knowledge on ancient empires, revolutions, and world-shaping conflicts.',
                    'icon' => 'monument'
                ],
                'questions' => [
                    [
                        'text' => 'Who was the first official Emperor of the Roman Empire?',
                        'explanation' => 'Augustus Caesar (born Octavian) became the first Emperor of Rome in 27 BC after the fall of the Roman Republic.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Augustus Caesar', 'is_correct' => true],
                            ['text' => 'Julius Caesar', 'is_correct' => false],
                            ['text' => 'Nero', 'is_correct' => false],
                            ['text' => 'Marcus Aurelius', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which country gifted the Statue of Liberty to the United States?',
                        'explanation' => 'The Statue of Liberty was a gift of friendship from the people of France to commemorate their alliance during the American Revolution.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'France', 'is_correct' => true],
                            ['text' => 'United Kingdom', 'is_correct' => false],
                            ['text' => 'Germany', 'is_correct' => false],
                            ['text' => 'Italy', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Who was the first President of the United States?',
                        'explanation' => 'George Washington served as the first president of the United States from 1789 to 1797.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'George Washington', 'is_correct' => true],
                            ['text' => 'Thomas Jefferson', 'is_correct' => false],
                            ['text' => 'Abraham Lincoln', 'is_correct' => false],
                            ['text' => 'John Adams', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which ancient civilization built the Great Pyramids of Giza?',
                        'explanation' => 'The Great Pyramids of Giza were built during the Old Kingdom of Ancient Egypt as monumental tombs for Pharaohs.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Ancient Egyptians', 'is_correct' => true],
                            ['text' => 'Babylonians', 'is_correct' => false],
                            ['text' => 'Ancient Romans', 'is_correct' => false],
                            ['text' => 'Persians', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In which year did the infamous Titanic ship sink in the North Atlantic?',
                        'explanation' => 'The Titanic struck an iceberg and sank on the night of April 15, 1912, during its maiden voyage.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => '1912', 'is_correct' => true],
                            ['text' => '1905', 'is_correct' => false],
                            ['text' => '1918', 'is_correct' => false],
                            ['text' => '1923', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Who was the leader of the Soviet Union during World War II?',
                        'explanation' => 'Joseph Stalin served as the General Secretary of the Communist Party of the Soviet Union throughout World War II.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Joseph Stalin', 'is_correct' => true],
                            ['text' => 'Vladimir Lenin', 'is_correct' => false],
                            ['text' => 'Leon Trotsky', 'is_correct' => false],
                            ['text' => 'Nikita Khrushchev', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Who was the famous queen of ancient Egypt known for her alliances with Julius Caesar and Mark Antony?',
                        'explanation' => 'Cleopatra VII was the last active ruler of the Ptolemaic Kingdom of Egypt, famous for her political alliances and romance with Roman leaders.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Cleopatra', 'is_correct' => true],
                            ['text' => 'Nefertiti', 'is_correct' => false],
                            ['text' => 'Hatshepsut', 'is_correct' => false],
                            ['text' => 'Zenobia', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In which city was the first modern Olympic Games held in 1896?',
                        'explanation' => 'The first modern Olympic Games were held in Athens, Greece, in April 1896 to honor the birthplace of the ancient games.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Athens, Greece', 'is_correct' => true],
                            ['text' => 'Paris, France', 'is_correct' => false],
                            ['text' => 'Rome, Italy', 'is_correct' => false],
                            ['text' => 'London, UK', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'The Code of Hammurabi, one of the earliest legal codes, originated in which empire?',
                        'explanation' => 'The Code of Hammurabi was enacted by King Hammurabi of the Babylonian Empire around 1754 BC.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Babylonian Empire', 'is_correct' => true],
                            ['text' => 'Egyptian Empire', 'is_correct' => false],
                            ['text' => 'Roman Empire', 'is_correct' => false],
                            ['text' => 'Persian Empire', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In which year did the French Revolution officially begin?',
                        'explanation' => 'The French Revolution officially started in 1789 with the storming of the Bastille on July 14th.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => '1789', 'is_correct' => true],
                            ['text' => '1776', 'is_correct' => false],
                            ['text' => '1812', 'is_correct' => false],
                            ['text' => '1492', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What was the name of the peace treaty signed in 1919 that officially ended World War I?',
                        'explanation' => 'The Treaty of Versailles was signed on June 28, 1919, in the Palace of Versailles, ending the state of war between Germany and the Allied Powers.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Treaty of Versailles', 'is_correct' => true],
                            ['text' => 'Treaty of Paris', 'is_correct' => false],
                            ['text' => 'Treaty of Berlin', 'is_correct' => false],
                            ['text' => 'League of Nations Covenant', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which empire was ruled by Genghis Khan?',
                        'explanation' => 'Genghis Khan founded and ruled the Mongol Empire, which became the largest contiguous land empire in history.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Mongol Empire', 'is_correct' => true],
                            ['text' => 'Ottoman Empire', 'is_correct' => false],
                            ['text' => 'Roman Empire', 'is_correct' => false],
                            ['text' => 'Mughal Empire', 'is_correct' => false],
                        ]
                    ]
                ]
            ],
            [
                'category' => [
                    'name' => 'Pop Culture & Cinema',
                    'slug' => 'pop-culture',
                    'description' => 'Questions about modern Hollywood blockbusters, famous characters, books, and award shows.',
                    'icon' => 'popcorn'
                ],
                'questions' => [
                    [
                        'text' => 'Which Marvel character in "The Avengers" wields the hammer Mjolnir?',
                        'explanation' => 'Thor, the Norse God of Thunder, is the worthy wielder of the mystical hammer Mjolnir.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Thor', 'is_correct' => true],
                            ['text' => 'Iron Man', 'is_correct' => false],
                            ['text' => 'Captain America', 'is_correct' => false],
                            ['text' => 'The Hulk', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which movie franchise features the character Jack Sparrow?',
                        'explanation' => 'Captain Jack Sparrow is the protagonist of the Pirates of the Caribbean movie series, played by Johnny Depp.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Pirates of the Caribbean', 'is_correct' => true],
                            ['text' => 'Lord of the Rings', 'is_correct' => false],
                            ['text' => 'Harry Potter', 'is_correct' => false],
                            ['text' => 'Star Wars', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In the movie "Finding Nemo", what kind of fish is Nemo?',
                        'explanation' => 'Nemo and his father Marlin are clownfish (anemonefish), known for their bright orange and white stripes.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Clownfish', 'is_correct' => true],
                            ['text' => 'Blue Tang', 'is_correct' => false],
                            ['text' => 'Goldfish', 'is_correct' => false],
                            ['text' => 'Shark', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which popular video game features a green plumber named Luigi?',
                        'explanation' => 'Luigi is Mario\'s younger, taller twin brother and co-protagonist of the Mario franchise by Nintendo.',
                        'difficulty' => 'easy',
                        'options' => [
                            ['text' => 'Super Mario Bros.', 'is_correct' => true],
                            ['text' => 'Sonic the Hedgehog', 'is_correct' => false],
                            ['text' => 'The Legend of Zelda', 'is_correct' => false],
                            ['text' => 'Minecraft', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Who is the author of the Harry Potter book series?',
                        'explanation' => 'J.K. Rowling wrote all seven novels in the Harry Potter franchise, starting in 1997.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'J.K. Rowling', 'is_correct' => true],
                            ['text' => 'George R.R. Martin', 'is_correct' => false],
                            ['text' => 'J.R.R. Tolkien', 'is_correct' => false],
                            ['text' => 'Stephen King', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the name of the fictional continent where Game of Thrones takes place?',
                        'explanation' => 'The main storylines of Game of Thrones take place on the fictional continent of Westeros.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Westeros', 'is_correct' => true],
                            ['text' => 'Essos', 'is_correct' => false],
                            ['text' => 'Tamriel', 'is_correct' => false],
                            ['text' => 'Middle-earth', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Who played the character of Iron Man / Tony Stark in the Marvel Cinematic Universe?',
                        'explanation' => 'Robert Downey Jr. portrayed Tony Stark starting with the 2008 film "Iron Man" up to "Avengers: Endgame" in 2019.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Robert Downey Jr.', 'is_correct' => true],
                            ['text' => 'Chris Evans', 'is_correct' => false],
                            ['text' => 'Mark Ruffalo', 'is_correct' => false],
                            ['text' => 'Christian Bale', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'What is the highest-grossing film of all time (unadjusted for inflation)?',
                        'explanation' => 'James Cameron\'s 2009 film "Avatar" is the highest-grossing film in history, surpassing $2.9 billion worldwide.',
                        'difficulty' => 'medium',
                        'options' => [
                            ['text' => 'Avatar', 'is_correct' => true],
                            ['text' => 'Avengers: Endgame', 'is_correct' => false],
                            ['text' => 'Titanic', 'is_correct' => false],
                            ['text' => 'Star Wars: The Force Awakens', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which film won the first-ever Academy Award for Best Picture in 1929?',
                        'explanation' => '"Wings", a silent film about World War I fighter pilots, won the first-ever Outstanding Picture award.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Wings', 'is_correct' => true],
                            ['text' => 'Sunrise', 'is_correct' => false],
                            ['text' => 'Metropolis', 'is_correct' => false],
                            ['text' => 'The Jazz Singer', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Who directed the 2010 mind-bending science fiction film "Inception"?',
                        'explanation' => 'Inception was directed, written, and co-produced by Christopher Nolan.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Christopher Nolan', 'is_correct' => true],
                            ['text' => 'Steven Spielberg', 'is_correct' => false],
                            ['text' => 'Quentin Tarantino', 'is_correct' => false],
                            ['text' => 'James Cameron', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'In the movie "The Matrix", what color pill does Neo take to wake up to the real world?',
                        'explanation' => 'Neo chooses the red pill offered by Morpheus to learn the truth about the Matrix, whereas the blue pill would keep him in the simulation.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Red', 'is_correct' => true],
                            ['text' => 'Blue', 'is_correct' => false],
                            ['text' => 'Green', 'is_correct' => false],
                            ['text' => 'Yellow', 'is_correct' => false],
                        ]
                    ],
                    [
                        'text' => 'Which actor won his first Best Actor Oscar for his performance in the 2015 movie "The Revenant"?',
                        'explanation' => 'Leonardo DiCaprio won the Academy Award for Best Actor for his role as Hugh Glass in "The Revenant" after several previous nominations.',
                        'difficulty' => 'hard',
                        'options' => [
                            ['text' => 'Leonardo DiCaprio', 'is_correct' => true],
                            ['text' => 'Matt Damon', 'is_correct' => false],
                            ['text' => 'Christian Bale', 'is_correct' => false],
                            ['text' => 'Tom Hardy', 'is_correct' => false],
                        ]
                    ]
                ]
            ],
        ];

        // 3. Insert Category and Question structure
        foreach ($quizData as $item) {
            $category = Category::updateOrCreate(
                ['slug' => $item['category']['slug']],
                [
                    'name' => $item['category']['name'],
                    'description' => $item['category']['description'],
                    'icon' => $item['category']['icon'],
                ]
            );

            foreach ($item['questions'] as $qData) {
                $question = Question::create([
                    'category_id' => $category->id,
                    'question_text' => $qData['text'],
                    'explanation' => $qData['explanation'],
                    'difficulty' => $qData['difficulty'],
                ]);

                foreach ($qData['options'] as $oData) {
                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $oData['text'],
                        'is_correct' => $oData['is_correct'],
                    ]);
                }
            }
        }
    }
}
