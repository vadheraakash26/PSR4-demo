# psr4-demo

A small demo of PSR-4 autoloading in PHP using Composer.

## What it shows
- Classes are loaded automatically, with no manual require statements.
- The namespace matches the folder path under src/.

## Project structure
- src/Models/User.php : the User class (App\Models\User)
- src/Logger.php : the Logger class (App\Logger)
- index.php : creates both classes and runs them
- composer.json : maps the App\ namespace to src/
- .gitignore : ignores the vendor/ folder

## How to run
1. Install Composer.
2. Run: composer install
3. Open index.php in the browser (XAMPP) or run: php index.php

## Notes
After changing composer.json, run: composer dump-autoload
