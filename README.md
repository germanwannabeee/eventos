# After Pass - Backend

This is the backend for the After Pass application, a platform to discover and share nightlife events in Argentina. It's built with Node.js and Express, and uses a simple JSON file-based database.

## Installation

1.  Clone the repository.
2.  Install the dependencies:
    ```bash
    npm install
    ```

## Running the Server

To start the server, run the following command:

```bash
npm start
```

The server will start on `http://localhost:3000`.

*Note: I haven't added a `start` script to `package.json` yet. I will add it in a later step.*

## API Endpoints

The following API endpoints are available:

### Events

-   `GET /api/events`: Get a list of all events.
-   `GET /api/events/:id`: Get a single event by its ID.
-   `POST /api/events`: Create a new event.
-   `PUT /api/events/:id`: Update an event by its ID.
-   `DELETE /api/events/:id`: Delete an event by its ID.

### Users

-   `GET /api/users`: Get a list of all users (passwords are not included).
-   `GET /api/users/:id`: Get a single user by their ID (password is not included).
-   `POST /api/users`: Create a new user.

### Categories

-   `GET /api/categories`: Get a list of all event categories.
