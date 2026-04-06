# Bookstore API - Project Documentation

This document provides technical details for the implemented Online Bookstore API.

## Project Overview
A RESTful API for an online bookstore that handles book inventory, user reviews, and automatic content fetching from a third-party service.

## Core Features
1.  **Book Inventory**: Complete search functionality with pagination and sorting.
2.  **Review System**: Authenticated users can post reviews with comments.
3.  **Admin Tools**: Administrators have exclusive access to manage books and delete reviews.
4.  **Automatic Content Fetching**: Creating a book automatically queues a background job to fetch its table of contents via an external API.
5.  **Currency Converter**: Built-in USD to Rupiah (IDR) formatter.

## Running the Application

### Installation
```bash
composer install
cp .env.example .env
php artisan db:init
php artisan migrate --seed
```

### Starting the Server
```bash
php artisan serve
```

### Running Tests
To ensure the application is correctly configured:
```bash
php artisan test
```
*   **Passed Tests**: 62
*   **Coverage**: All requirement-based feature tests pass including validation, sorting, and background job logic.

## API Documentation

### Books List
*   **Path**: `GET /api/books`
*   **Query Params**: `page`, `sortColumn`, `sortDirection`, `title`, `authors`.
*   **Notes**: `avg_review` is calculated dynamically and can be used for sorting.

### Create Book
*   **Path**: `POST /api/books`
*   **Headers**: `Authorization: Bearer <token>`
*   **Access**: Admin Only.
*   **Automation**: Dispatches `RetreiveBookContentsJob` on success.

### Add Review
*   **Path**: `POST /api/books/{id}/reviews`
*   **Headers**: `Authorization: Bearer <token>`
*   **Validation**: Accepts `review` (1-10) and `comment`.

### Delete Review
*   **Path**: `DELETE /api/books/{bookId}/reviews/{reviewId}`
*   **Headers**: `Authorization: Bearer <token>`
*   **Access**: Admin Only.

## Technical Implementation Details
*   **Auth Guard**: The system uses the `api` guard as the default for all operations.
*   **Resources**: Laravel API Resources (`AuthorResource`, `BookResource`, etc.) ensure clean response formats.
*   **Validation**: Robust `FormRequests` with custom validation rules to prevent database integrity issues.
*   **Background Jobs**: Implemented using Laravel's `ShouldQueue` interface for optimal performance during book creation.
*   **SQL Schema**: Uses SQLite by default for simplicity in the test environment.
