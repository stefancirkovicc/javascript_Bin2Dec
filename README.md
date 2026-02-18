Bin2Dec – Binary to Decimal Converter (PHP)

Simple PHP web application that converts an 8-bit binary number into its decimal representation.

This project demonstrates:

Input validation

Manual binary-to-decimal conversion algorithm

Basic session handling

Simple form processing in PHP

Features

Accepts binary numbers between 1 and 8 digits

Validates input (only 0 and 1 allowed)

Displays conversion result

Displays clear error messages

Uses session-based flash messaging

Manual binary → decimal conversion (no built-in PHP conversion functions)

How It Works

The conversion is done manually using the power-of-two formula:

For each digit:

decimal += 2^(position)


Example:

Binary: 1010
Decimal: 8 + 2 = 10


The script loops through each digit and calculates the decimal value.

Technologies Used

PHP

HTML

CSS (inline styling)

Sessions

How to Run

Place the project inside your local server directory (XAMPP, Laragon, etc.)

Start Apache

Open in browser:

http://localhost/your-folder-name/index.php


Or run with built-in PHP server:

php -S localhost:8000


Then visit:

http://localhost:8000

What This Project Demonstrates

Understanding of binary number systems

Loop-based algorithm implementation

Server-side validation

Basic session usage

Clean form processing structure

👤 Author

Stefan Cirkovic
