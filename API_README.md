# API Documentation

This is the documentation for the Project Management API.

## Base URL

All API endpoints are prefixed with `/api`.

## Endpoints

### Projects

- `GET /api/projects` - List all projects
- `POST /api/projects` - Create a new project
- `GET /api/projects/{project}` - Get a specific project
- `PUT /api/projects/{project}` - Update a project
- `DELETE /api/projects/{project}` - Delete a project

### Project Structure

```json
{
    "id": 1,
    "uuid": "550e8400-e29b-41d4-a716-446655440000",
    "title": "Project Title",
    "description": "Project description",
    "image": "projects/image.jpg",
    "category_id": 1,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z",
    "category": {
        "id": 1,
        "name": "Category Name",
        "slug": "category-name",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z"
    }
}
```

### Creating a Project

**Endpoint:** `POST /api/projects`

**Headers:**
- `Content-Type: multipart/form-data`
- `Accept: application/json`

**Body Parameters:**
- `title` (required): The title of the project
- `description` (optional): The description of the project
- `image` (optional): Project image file (max 2MB, jpeg,png,jpg,gif,svg)
- `category_id` (required): ID of the category this project belongs to

### Updating a Project

**Endpoint:** `PUT /api/projects/{project}`

**Headers:**
- `Content-Type: multipart/form-data`
- `Accept: application/json`
- `X-HTTP-Method-Override: PUT` (if needed for form submission)

**Body Parameters:**
- `title` (optional): The title of the project
- `description` (optional): The description of the project
- `image` (optional): New project image file (max 2MB, jpeg,png,jpg,gif,svg)
- `category_id` (optional): ID of the category this project belongs to

## Seeding the Database

To populate the database with test data, run:

```bash
php artisan migrate:fresh --seed
```

This will:
1. Drop all tables and run migrations
2. Seed the database with 5 categories and 20 projects

## Storage

Uploaded images are stored in `storage/app/public/projects` and are accessible via the `/storage` URL.

## Authentication

Currently, the API does not require authentication. In a production environment, you should implement proper authentication using Laravel Sanctum or Passport.
