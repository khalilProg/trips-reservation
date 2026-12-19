# Trips Reservation & Admin Dashboard

Copy of [projet-web3](https://github.com/zaabola/projet-web3), with local Docker configuration.

Run `docker compose up --build -d` and visit http://localhost:8081/View/FrontOffice/ to browse excursions. The database is MySQL and persists in a Docker volume. The setup uses an empty MySQL root password for local development only; do not expose it publicly.

The upstream repository does not include its original database. Use the demo dump below for the reservation module, or import an original dump with `docker compose exec -T database mysql -uroot emprunt < dump.sql`. CAPTCHA and password-reset mail require separate configuration.

## Local reservation demo

Load the included schema and fictional records into the running local MySQL container:

```sh
docker compose exec -T database mysql -uroot emprunt < docker/demo.sql
```

Open http://localhost:8081/View/FrontOffice/login.php. Use `voyageur@example.test` for the booking form or `admin@example.test` for the reservation dashboard. Both local demo accounts use `TripsDemo2026!`. The dump covers the reservation module and its entry pages. Load the optional module schema below to browse the additional sections.

Bookings can be saved locally without email. To send booking confirmations through a local SMTP server, set `RESERVATION_SMTP_HOST`, `RESERVATION_SMTP_PORT` (defaults to 1025), and `RESERVATION_SMTP_FROM` in the app container.

The public catalog shows remaining seats from MySQL. Choose a destination to prefill the booking form, then sign in to reserve. The admin dashboard shows capacity, reservations by destination, and recent bookings.

## Project structure

- `src/Controller` and `src/Model` contain application logic and data models.
- `src/View` contains shared layout code.
- `config` contains the database connection.
- `View/FrontOffice` and `View/BackOffice` contain browser entry points and their assets. Existing front-office URLs are preserved. Apache redirects the older `Backoffice` spelling.
- `View/LegacyAssets` holds compatibility styles and scripts. The app uses the shared Basma stylesheet for navigation and page styles.
- `docker` contains Apache configuration and local fixtures.

For the original library, shop, guides and donation pages, also load the optional module schema:

```sh
docker compose exec -T database mysql -uroot emprunt < docker/modules.sql
```

The local demo supports browsing those modules. It does not collect payment card details.
