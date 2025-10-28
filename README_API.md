# To-Do API (for classroom Postman exercise)

This repo contains a simple To-Do API for classroom activities. It implements a minimal token-based auth system (api_token on the users table) and CRUD for tasks.

Endpoints (base path: /api):

-   POST /register (body: name, email, password, password_confirmation) -> creates user and returns token
-   POST /login (body: email, password) -> returns token
-   GET /tasks -> list authenticated user's tasks
-   POST /tasks (body: title, description?, status?) -> create task
-   GET /tasks/{id} -> show task (must belong to user)
-   PUT /tasks/{id} -> update task (must belong to user)
-   DELETE /tasks/{id} -> delete task (must belong to user)

Authentication:

-   The API uses a simple `api_token` stored on the `users` table.
-   Send it as `Authorization: Bearer {token}` header, or as `api_token` header or query string.

Classroom exercise (Postman):

1. Run migrations: `php artisan migrate` (ensure your .env DB is configured).
2. Register two users via `POST /api/register` (include `password_confirmation`).
3. Login both users via `POST /api/login` and save each returned token in Postman environment.
4. Using user A's token, create 3 tasks (POST /api/tasks).
5. Using user B's token, create 2 tasks.
6. Retrieve tasks for each user (GET /api/tasks) and verify they only see their own tasks.
7. Update one of user A's tasks to change `status` to `done` (PUT /api/tasks/{id}).
8. Delete one of user B's tasks (DELETE /api/tasks/{id}).

Notes & assumptions:

-   This implementation purposely uses a simple api_token column instead of a package (Sanctum) to keep the exercise lightweight.
-   Passwords are hashed using Laravel's native hashing (see User model cast in repo).
-   Make sure `APP_URL` and DB settings in `.env` are correct before running migrations.
