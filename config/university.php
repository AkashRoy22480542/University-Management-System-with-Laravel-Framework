<?php

return [
    'name' => env('UNIVERSITY_NAME', 'Northern Star University'),
    'per_page' => 10,

    // Minimum marks => [letter grade, grade point]
    'grades' => [
        80 => ['A+', 4.00],
        75 => ['A', 3.75],
        70 => ['A-', 3.50],
        65 => ['B+', 3.25],
        60 => ['B', 3.00],
        55 => ['B-', 2.75],
        50 => ['C+', 2.50],
        45 => ['C', 2.25],
        40 => ['D', 2.00],
        0 => ['F', 0.00],
    ],

    'demo_password' => env('DEMO_PASSWORD', 'password'),
];
