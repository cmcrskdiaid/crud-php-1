#!/bin/bash

# Variables
DB_NAME="php_crud_1_database"
DB_USER="root"        # Change if needed
DB_PASS=""            # Change if needed
TABLE_NAME="employees"

# SQL commands
SQL="
CREATE DATABASE IF NOT EXISTS $DB_NAME;
USE $DB_NAME;
CREATE TABLE IF NOT EXISTS $TABLE_NAME (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    poste VARCHAR(100) NOT NULL,
    departement VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL
);
"

# Execute SQL
echo "Creating database and table..."
mysql -u "$DB_USER" -p"$DB_PASS" -e "$SQL"

if [ $? -eq 0 ]; then
    echo "Database '$DB_NAME' and table '$TABLE_NAME' created successfully."
else
    echo "Failed to create database or table."
fi
