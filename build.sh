#!/usr/bin/env bash
# Exit on error
set -o errexit

# Modify this line as needed for your package manager (pip, poetry, etc.)
npm install

# Convert static asset files
npm run build

# Apply any outstanding database migrations
php artisan migrate
