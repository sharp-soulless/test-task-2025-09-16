
# Test task


## Requirements

- PHP 8.4
- SQLite

## Getting Started

### 1. Install Dependencies
```
composer install
```
### 2. Database Setup

Create the database schema:
```
php bin/console orm:schema-tool:create
```
Seed the database with sample data:
```
php bin/console seed
```
### 3. Start the Server

Launch the built-in PHP development server:
```
php -S localhost:8000
```
The application will be available at `http://localhost:8000`

## Testing

### API Endpoints

Test the import functionality using the following endpoint:
```

POST http://localhost:8000/api/import
```
You can test this in your Postman, or use curl.

# Task 4. Sequence diagram of payment process

![Sequence diagram](images/sequence_diagram.png)