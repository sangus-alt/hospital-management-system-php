#!/bin/bash

# Hospital Management System - Setup Script

echo "========================================="
echo "Hospital Management System - Setup Script"
echo "========================================="

# Check for PHP
if ! command -v php &> /dev/null; then
    echo "PHP not found! Please install PHP 8.0 or higher."
    exit 1
fi

# Check for PostgreSQL
if ! command -v psql &> /dev/null; then
    echo "PostgreSQL not found! Please install PostgreSQL 12 or higher."
    exit 1
fi

# Create storage directories if they don't exist
mkdir -p storage/logs
mkdir -p storage/uploads/patients
mkdir -p storage/uploads/documents
mkdir -p public/assets/css
mkdir -p public/assets/js
mkdir -p public/assets/img

# Set permissions
chmod -R 755 public
chmod -R 755 app
chmod -R 777 storage

# Database setup
read -p "Do you want to set up the database? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    read -p "PostgreSQL username: " pguser
    read -sp "PostgreSQL password: " pgpass
    echo
    read -p "Database name (default: hospitaldb): " dbname
    dbname=${dbname:-hospitaldb}
    
    echo "Creating database..."
    PGPASSWORD=$pgpass createdb -U $pguser $dbname
    
    echo "Initializing database schema..."
    PGPASSWORD=$pgpass psql -U $pguser -d $dbname -f config/init.sql
    
    # Update database config
    sed -i "s/'host' => 'localhost'/'host' => 'localhost'/g" config/database.php
    sed -i "s/'database' => 'hospitaldb'/'database' => '$dbname'/g" config/database.php
    sed -i "s/'username' => 'postgres'/'username' => '$pguser'/g" config/database.php
    sed -i "s/'password' => 'password'/'password' => '$pgpass'/g" config/database.php
    
    echo "Database setup completed!"
fi

echo
echo "Setup completed successfully!"
echo "To run the application with PHP's built-in server:"
echo "cd public && php -S localhost:8000"

exit 0