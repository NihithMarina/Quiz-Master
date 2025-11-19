<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Quiz data structure
$quizzes = [
    'general' => [
        'easy' => [
            [
                'id' => 101,
                'question' => 'What is the capital of India?',
                'options' => ['Mumbai', 'Kolkata', 'New Delhi', 'Chennai'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 102,
                'question' => 'Which planet is known as the Red Planet?',
                'options' => ['Earth', 'Mars', 'Jupiter', 'Saturn'],
                'answer' => 1,
                'timeLimit' => 15
            ],
            [
                'id' => 103,
                'question' => 'Who painted the Mona Lisa?',
                'options' => ['Van Gogh', 'Picasso', 'Da Vinci', 'Rembrandt'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 104,
                'question' => 'How many continents are there?',
                'options' => ['5', '6', '7', '8'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 105,
                'question' => 'What is the largest ocean on Earth?',
                'options' => ['Atlantic', 'Pacific', 'Indian', 'Arctic'],
                'answer' => 1,
                'timeLimit' => 20
            ]
        ],
        'medium' => [
            [
                'id' => 106,
                'question' => 'In which year did the Titanic sink?',
                'options' => ['1912', '1905', '1920', '1898'],
                'answer' => 0,
                'timeLimit' => 20
            ],
            [
                'id' => 107,
                'question' => 'What is the chemical symbol for Gold?',
                'options' => ['Au', 'Ag', 'Fe', 'Pb'],
                'answer' => 0,
                'timeLimit' => 15
            ],
            [
                'id' => 108,
                'question' => 'Who wrote "Romeo and Juliet"?',
                'options' => ['Charles Dickens', 'William Shakespeare', 'Jane Austen', 'Mark Twain'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 109,
                'question' => 'What is the smallest country in the world?',
                'options' => ['Monaco', 'Vatican City', 'San Marino', 'Liechtenstein'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 110,
                'question' => 'How many strings does a standard guitar have?',
                'options' => ['4', '5', '6', '7'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 111,
                'question' => 'What color is a ruby?',
                'options' => ['Blue', 'Green', 'Red', 'Yellow'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 112,
                'question' => 'What is the tallest mountain in the world?',
                'options' => ['K2', 'Mount Everest', 'Kilimanjaro', 'Denali'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 113,
                'question' => 'How many players are on a soccer team?',
                'options' => ['9', '10', '11', '12'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 114,
                'question' => 'What is the capital of Australia?',
                'options' => ['Sydney', 'Melbourne', 'Canberra', 'Brisbane'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 115,
                'question' => 'Which instrument has 88 keys?',
                'options' => ['Guitar', 'Piano', 'Violin', 'Drums'],
                'answer' => 1,
                'timeLimit' => 15
            ]
        ],
        'hard' => [
            [
                'id' => 116,
                'question' => 'Who wrote "In Search of Lost Time"?',
                'options' => ['Proust', 'Joyce', 'Kafka', 'Camus'],
                'answer' => 0,
                'timeLimit' => 25
            ],
            [
                'id' => 117,
                'question' => 'What is the longest river in the world?',
                'options' => ['Amazon', 'Nile', 'Yangtze', 'Mississippi'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 118,
                'question' => 'In which year did World War I begin?',
                'options' => ['1912', '1914', '1916', '1918'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 119,
                'question' => 'What is the currency of Japan?',
                'options' => ['Yuan', 'Won', 'Yen', 'Ringgit'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 120,
                'question' => 'Who composed "The Four Seasons"?',
                'options' => ['Mozart', 'Vivaldi', 'Bach', 'Beethoven'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 121,
                'question' => 'What is the smallest prime number?',
                'options' => ['0', '1', '2', '3'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 122,
                'question' => 'In which country did the Renaissance begin?',
                'options' => ['France', 'Italy', 'Spain', 'Greece'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 123,
                'question' => 'What is the capital of Iceland?',
                'options' => ['Oslo', 'Helsinki', 'Reykjavik', 'Copenhagen'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 124,
                'question' => 'Who discovered penicillin?',
                'options' => ['Marie Curie', 'Alexander Fleming', 'Louis Pasteur', 'Isaac Newton'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 125,
                'question' => 'What is the rarest blood type?',
                'options' => ['O negative', 'AB negative', 'B negative', 'A negative'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 126,
                'question' => 'Which language has the most native speakers?',
                'options' => ['English', 'Spanish', 'Mandarin Chinese', 'Hindi'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 127,
                'question' => 'What is the deepest ocean trench?',
                'options' => ['Java Trench', 'Mariana Trench', 'Puerto Rico Trench', 'Tonga Trench'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 128,
                'question' => 'Who painted "The Starry Night"?',
                'options' => ['Claude Monet', 'Vincent van Gogh', 'Pablo Picasso', 'Salvador Dali'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 129,
                'question' => 'What is the chemical symbol for Tungsten?',
                'options' => ['T', 'Tu', 'W', 'Tg'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 130,
                'question' => 'In which year was the first iPhone released?',
                'options' => ['2005', '2006', '2007', '2008'],
                'answer' => 2,
                'timeLimit' => 25
            ]
        ]
    ],
    'math' => [
        'easy' => [
            [
                'id' => 201,
                'question' => '2 + 3 = ?',
                'options' => ['3', '4', '5', '6'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 202,
                'question' => 'What is the square root of 16?',
                'options' => ['2', '3', '4', '5'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 203,
                'question' => '10 - 4 = ?',
                'options' => ['5', '6', '7', '4'],
                'answer' => 1,
                'timeLimit' => 15
            ],
            [
                'id' => 204,
                'question' => '5 × 7 = ?',
                'options' => ['30', '32', '35', '40'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 205,
                'question' => 'What is 20 ÷ 4?',
                'options' => ['4', '5', '6', '7'],
                'answer' => 1,
                'timeLimit' => 15
            ]
        ],
        'medium' => [
            [
                'id' => 206,
                'question' => 'Solve for x: 2x - 4 = 10',
                'options' => ['5', '6', '7', '8'],
                'answer' => 2,
                'timeLimit' => 30
            ],
            [
                'id' => 207,
                'question' => 'What is 15% of 200?',
                'options' => ['20', '25', '30', '35'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 208,
                'question' => 'What is the value of 3² + 4²?',
                'options' => ['14', '20', '25', '30'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 209,
                'question' => 'If a triangle has angles 60° and 80°, what is the third angle?',
                'options' => ['30°', '40°', '50°', '60°'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 210,
                'question' => 'What is the area of a rectangle with length 8 and width 5?',
                'options' => ['30', '35', '40', '45'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 211,
                'question' => 'What is 12 × 12?',
                'options' => ['120', '124', '144', '156'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 212,
                'question' => 'What is 25% of 80?',
                'options' => ['15', '20', '25', '30'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 213,
                'question' => 'Solve: 3x + 9 = 24',
                'options' => ['3', '4', '5', '6'],
                'answer' => 2,
                'timeLimit' => 30
            ],
            [
                'id' => 214,
                'question' => 'What is the perimeter of a square with side 7?',
                'options' => ['21', '28', '35', '49'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 215,
                'question' => 'What is the volume of a cube with side 3?',
                'options' => ['9', '18', '27', '36'],
                'answer' => 2,
                'timeLimit' => 30
            ]
        ],
        'hard' => [
            [
                'id' => 216,
                'question' => 'What is the value of Pi to 4 decimal places?',
                'options' => ['3.1412', '3.1416', '3.1415', '3.1419'],
                'answer' => 2,
                'timeLimit' => 30
            ],
            [
                'id' => 217,
                'question' => 'Solve: 3x² - 12 = 0 (positive value)',
                'options' => ['1', '2', '3', '4'],
                'answer' => 1,
                'timeLimit' => 40
            ],
            [
                'id' => 218,
                'question' => 'What is the derivative of x³?',
                'options' => ['x²', '2x²', '3x²', '3x'],
                'answer' => 2,
                'timeLimit' => 35
            ],
            [
                'id' => 219,
                'question' => 'What is log₁₀(1000)?',
                'options' => ['2', '3', '4', '5'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 220,
                'question' => 'What is the sum of angles in a hexagon?',
                'options' => ['540°', '720°', '900°', '1080°'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 221,
                'question' => 'Solve: 2x² + 5x - 3 = 0 (larger value)',
                'options' => ['0.5', '1', '1.5', '2'],
                'answer' => 0,
                'timeLimit' => 40
            ],
            [
                'id' => 222,
                'question' => 'What is the integral of 2x?',
                'options' => ['2', 'x²', '2x²', 'x² + C'],
                'answer' => 3,
                'timeLimit' => 35
            ],
            [
                'id' => 223,
                'question' => 'What is sin(30°)?',
                'options' => ['0.5', '0.707', '0.866', '1'],
                'answer' => 0,
                'timeLimit' => 30
            ],
            [
                'id' => 224,
                'question' => 'What is the Fibonacci number at position 8?',
                'options' => ['13', '21', '34', '55'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 225,
                'question' => 'What is the greatest common divisor of 48 and 72?',
                'options' => ['12', '16', '24', '36'],
                'answer' => 2,
                'timeLimit' => 35
            ],
            [
                'id' => 226,
                'question' => 'What is e (Euler\'s number) to 2 decimal places?',
                'options' => ['2.17', '2.52', '2.72', '3.14'],
                'answer' => 2,
                'timeLimit' => 30
            ],
            [
                'id' => 227,
                'question' => 'What is the determinant of [[2,3],[1,4]]?',
                'options' => ['5', '6', '7', '8'],
                'answer' => 0,
                'timeLimit' => 40
            ],
            [
                'id' => 228,
                'question' => 'What is the square root of 169?',
                'options' => ['11', '12', '13', '14'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 229,
                'question' => 'What is 7! (7 factorial)?',
                'options' => ['720', '5040', '40320', '362880'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 230,
                'question' => 'Convert binary 1011 to decimal',
                'options' => ['9', '10', '11', '12'],
                'answer' => 2,
                'timeLimit' => 35
            ]
        ]
    ],
    'science' => [
        'easy' => [
            [
                'id' => 301,
                'question' => 'What gas do plants absorb?',
                'options' => ['Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Helium'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 302,
                'question' => 'How many bones are in the adult human body?',
                'options' => ['206', '205', '210', '208'],
                'answer' => 0,
                'timeLimit' => 20
            ],
            [
                'id' => 303,
                'question' => 'What is the chemical formula for water?',
                'options' => ['H2O', 'CO2', 'O2', 'H2O2'],
                'answer' => 0,
                'timeLimit' => 15
            ],
            [
                'id' => 304,
                'question' => 'Which organ pumps blood throughout the body?',
                'options' => ['Brain', 'Lungs', 'Heart', 'Liver'],
                'answer' => 2,
                'timeLimit' => 15
            ],
            [
                'id' => 305,
                'question' => 'What planet is closest to the Sun?',
                'options' => ['Venus', 'Mercury', 'Mars', 'Earth'],
                'answer' => 1,
                'timeLimit' => 20
            ]
        ],
        'medium' => [
            [
                'id' => 306,
                'question' => 'What is the powerhouse of the cell?',
                'options' => ['Nucleus', 'Ribosome', 'Mitochondria', 'Golgi Apparatus'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 307,
                'question' => 'What is the atomic number of Carbon?',
                'options' => ['4', '6', '8', '12'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 308,
                'question' => 'What type of rock is formed from cooled lava?',
                'options' => ['Sedimentary', 'Metamorphic', 'Igneous', 'Limestone'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 309,
                'question' => 'What is the process by which plants make food?',
                'options' => ['Respiration', 'Photosynthesis', 'Fermentation', 'Digestion'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 310,
                'question' => 'How many chambers does the human heart have?',
                'options' => ['2', '3', '4', '5'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 311,
                'question' => 'What is the boiling point of water in Celsius?',
                'options' => ['90°C', '100°C', '110°C', '120°C'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 312,
                'question' => 'What is the largest organ in the human body?',
                'options' => ['Liver', 'Brain', 'Skin', 'Heart'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 313,
                'question' => 'What force keeps planets in orbit around the Sun?',
                'options' => ['Magnetism', 'Gravity', 'Friction', 'Inertia'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 314,
                'question' => 'What is the pH of pure water?',
                'options' => ['5', '6', '7', '8'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 315,
                'question' => 'Which vitamin is produced when skin is exposed to sunlight?',
                'options' => ['Vitamin A', 'Vitamin C', 'Vitamin D', 'Vitamin E'],
                'answer' => 2,
                'timeLimit' => 25
            ]
        ],
        'hard' => [
            [
                'id' => 316,
                'question' => 'What is the speed of light (approx)?',
                'options' => ['300,000 km/s', '150,000 km/s', '1,000 km/s', 'Light is instant'],
                'answer' => 0,
                'timeLimit' => 20
            ],
            [
                'id' => 317,
                'question' => 'What is the half-life of Carbon-14?',
                'options' => ['5,730 years', '10,000 years', '1,000 years', '50,000 years'],
                'answer' => 0,
                'timeLimit' => 30
            ],
            [
                'id' => 318,
                'question' => 'What particle has no electric charge?',
                'options' => ['Proton', 'Electron', 'Neutron', 'Positron'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 319,
                'question' => 'What is the most abundant gas in Earth\'s atmosphere?',
                'options' => ['Oxygen', 'Carbon Dioxide', 'Nitrogen', 'Argon'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 320,
                'question' => 'What is the Heisenberg Uncertainty Principle related to?',
                'options' => ['Chemistry', 'Quantum Mechanics', 'Relativity', 'Thermodynamics'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 321,
                'question' => 'What is the atomic number of Uranium?',
                'options' => ['82', '88', '92', '94'],
                'answer' => 2,
                'timeLimit' => 30
            ],
            [
                'id' => 322,
                'question' => 'What is the chemical formula for table salt?',
                'options' => ['NaCl', 'KCl', 'CaCl2', 'MgCl2'],
                'answer' => 0,
                'timeLimit' => 25
            ],
            [
                'id' => 323,
                'question' => 'What is the strongest bone in the human body?',
                'options' => ['Tibia', 'Femur', 'Humerus', 'Skull'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 324,
                'question' => 'What is Avogadro\'s number (approx)?',
                'options' => ['6.02 × 10²³', '3.14 × 10²³', '9.81 × 10²³', '1.60 × 10²³'],
                'answer' => 0,
                'timeLimit' => 35
            ],
            [
                'id' => 325,
                'question' => 'What type of bond involves sharing electrons?',
                'options' => ['Ionic', 'Covalent', 'Metallic', 'Hydrogen'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 326,
                'question' => 'What is the first law of thermodynamics?',
                'options' => ['Energy cannot be created or destroyed', 'Entropy always increases', 'Action equals reaction', 'Objects in motion stay in motion'],
                'answer' => 0,
                'timeLimit' => 35
            ],
            [
                'id' => 327,
                'question' => 'What is the main component of the Sun?',
                'options' => ['Helium', 'Oxygen', 'Hydrogen', 'Carbon'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 328,
                'question' => 'What is the unit of electrical resistance?',
                'options' => ['Volt', 'Ampere', 'Ohm', 'Watt'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 329,
                'question' => 'What is the study of fungi called?',
                'options' => ['Mycology', 'Virology', 'Bacteriology', 'Botany'],
                'answer' => 0,
                'timeLimit' => 30
            ],
            [
                'id' => 330,
                'question' => 'What is the redshift in astronomy evidence of?',
                'options' => ['Stars cooling', 'Universe expanding', 'Black holes', 'Supernovas'],
                'answer' => 1,
                'timeLimit' => 35
            ]
        ]
    ],
    'history' => [
        'easy' => [
            [
                'id' => 401,
                'question' => 'Who was the first President of the United States?',
                'options' => ['Thomas Jefferson', 'George Washington', 'John Adams', 'Benjamin Franklin'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 402,
                'question' => 'In which year did World War II end?',
                'options' => ['1943', '1944', '1945', '1946'],
                'answer' => 2,
                'timeLimit' => 20
            ],
            [
                'id' => 403,
                'question' => 'Which ancient wonder of the world still exists?',
                'options' => ['Hanging Gardens', 'Colossus of Rhodes', 'Great Pyramid of Giza', 'Lighthouse of Alexandria'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 404,
                'question' => 'Who was known as the "Iron Lady"?',
                'options' => ['Queen Elizabeth', 'Margaret Thatcher', 'Indira Gandhi', 'Angela Merkel'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 405,
                'question' => 'Which empire built Machu Picchu?',
                'options' => ['Aztec', 'Maya', 'Inca', 'Olmec'],
                'answer' => 2,
                'timeLimit' => 20
            ]
        ],
        'medium' => [
            [
                'id' => 406,
                'question' => 'Who wrote the Declaration of Independence?',
                'options' => ['George Washington', 'Benjamin Franklin', 'Thomas Jefferson', 'John Adams'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 407,
                'question' => 'In which year did the Berlin Wall fall?',
                'options' => ['1987', '1989', '1991', '1993'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 408,
                'question' => 'Who was the first man to walk on the moon?',
                'options' => ['Buzz Aldrin', 'Neil Armstrong', 'Yuri Gagarin', 'John Glenn'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 409,
                'question' => 'Which civilization invented the wheel?',
                'options' => ['Egyptians', 'Romans', 'Mesopotamians', 'Greeks'],
                'answer' => 2,
                'timeLimit' => 30
            ],
            [
                'id' => 410,
                'question' => 'Who was the leader of the Soviet Union during World War II?',
                'options' => ['Lenin', 'Stalin', 'Khrushchev', 'Gorbachev'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 411,
                'question' => 'What was the name of the ship that brought Pilgrims to America?',
                'options' => ['Santa Maria', 'Mayflower', 'Beagle', 'Victoria'],
                'answer' => 1,
                'timeLimit' => 20
            ],
            [
                'id' => 412,
                'question' => 'Who was the British Prime Minister during most of WWII?',
                'options' => ['Chamberlain', 'Churchill', 'Attlee', 'Eden'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 413,
                'question' => 'In which year did Christopher Columbus reach the Americas?',
                'options' => ['1476', '1492', '1501', '1515'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 414,
                'question' => 'Who was the Egyptian queen who had relationships with Caesar and Mark Antony?',
                'options' => ['Nefertiti', 'Hatshepsut', 'Cleopatra', 'Nefertari'],
                'answer' => 2,
                'timeLimit' => 25
            ],
            [
                'id' => 415,
                'question' => 'What was the main cause of World War I?',
                'options' => ['Assassination of Archduke Franz Ferdinand', 'Treaty violations', 'Economic depression', 'Religious conflicts'],
                'answer' => 0,
                'timeLimit' => 30
            ]
        ],
        'hard' => [
            [
                'id' => 416,
                'question' => 'What year did the French Revolution begin?',
                'options' => ['1776', '1789', '1799', '1804'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 417,
                'question' => 'Who was the last Tsar of Russia?',
                'options' => ['Alexander III', 'Nicholas II', 'Peter III', 'Alexander II'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 418,
                'question' => 'In which year was the Magna Carta signed?',
                'options' => ['1066', '1215', '1348', '1492'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 419,
                'question' => 'Who was the first Roman Emperor?',
                'options' => ['Julius Caesar', 'Augustus', 'Nero', 'Tiberius'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 420,
                'question' => 'What was the name of the alliance between Germany, Italy, and Japan in WWII?',
                'options' => ['Triple Alliance', 'Axis Powers', 'Central Powers', 'Triple Entente'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 421,
                'question' => 'Who was the leader of the Mongol Empire?',
                'options' => ['Attila', 'Genghis Khan', 'Kublai Khan', 'Tamerlane'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 422,
                'question' => 'What year did the Battle of Hastings take place?',
                'options' => ['1066', '1215', '1346', '1415'],
                'answer' => 0,
                'timeLimit' => 35
            ],
            [
                'id' => 423,
                'question' => 'Who was the first Holy Roman Emperor?',
                'options' => ['Otto I', 'Charlemagne', 'Frederick I', 'Henry IV'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 424,
                'question' => 'What was the code name for the Allied invasion of Normandy?',
                'options' => ['Operation Barbarossa', 'Operation Overlord', 'Operation Market Garden', 'Operation Torch'],
                'answer' => 1,
                'timeLimit' => 30
            ],
            [
                'id' => 425,
                'question' => 'In which year did the Byzantine Empire fall?',
                'options' => ['1204', '1453', '1492', '1517'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 426,
                'question' => 'Who was the Carthaginian general who crossed the Alps?',
                'options' => ['Hannibal', 'Scipio', 'Hamilcar', 'Hasdrubal'],
                'answer' => 0,
                'timeLimit' => 30
            ],
            [
                'id' => 427,
                'question' => 'What was the name of the ship that sank in 1912?',
                'options' => ['Lusitania', 'Titanic', 'Britannic', 'Olympic'],
                'answer' => 1,
                'timeLimit' => 25
            ],
            [
                'id' => 428,
                'question' => 'Who was the Sun King of France?',
                'options' => ['Louis XIV', 'Louis XVI', 'Napoleon', 'Henry IV'],
                'answer' => 0,
                'timeLimit' => 30
            ],
            [
                'id' => 429,
                'question' => 'What year did the Spanish Armada attempt to invade England?',
                'options' => ['1568', '1588', '1608', '1628'],
                'answer' => 1,
                'timeLimit' => 35
            ],
            [
                'id' => 430,
                'question' => 'Who was the first female Prime Minister of India?',
                'options' => ['Pratibha Patil', 'Indira Gandhi', 'Sonia Gandhi', 'Sarojini Naidu'],
                'answer' => 1,
                'timeLimit' => 25
            ]
        ]
    ]
];

// Handle GET request to fetch quiz data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $category = isset($_GET['category']) ? $_GET['category'] : null;
    $difficulty = isset($_GET['difficulty']) ? $_GET['difficulty'] : null;

    if ($category && $difficulty) {
        // Return specific quiz questions
        if (isset($quizzes[$category][$difficulty])) {
            echo json_encode([
                'success' => true,
                'data' => $quizzes[$category][$difficulty]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Quiz not found'
            ]);
        }
    } else {
        // Return all available quizzes structure
        echo json_encode([
            'success' => true,
            'data' => $quizzes
        ]);
    }
}

// Handle POST request to submit quiz results
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data) {
        $category = $data['category'] ?? '';
        $difficulty = $data['difficulty'] ?? '';
        $score = $data['score'] ?? 0;
        $totalQuestions = $data['totalQuestions'] ?? 0;
        $percentage = $data['percentage'] ?? 0;
        
        // Here you could save to a database
        // For now, just return success
        echo json_encode([
            'success' => true,
            'message' => 'Quiz results submitted successfully',
            'data' => [
                'category' => $category,
                'difficulty' => $difficulty,
                'score' => $score,
                'totalQuestions' => $totalQuestions,
                'percentage' => $percentage
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid data'
        ]);
    }
}
?>
