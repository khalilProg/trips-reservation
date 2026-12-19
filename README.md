# Trips Reservation & Admin Dashboard

Copy of [projet-web3](https://github.com/zaabola/projet-web3), with local Docker configuration.

Run `docker compose up --build -d` and visit http://localhost:8081/View/FrontOffice/ . The database is MySQL and persists in a Docker volume. The setup uses an empty MySQL root password for local development only; do not expose it publicly.

The upstream repository does not include a database schema or seed data. Import the original `emprunt` database before using database-backed pages, for example with `docker compose exec -T database mysql -uroot emprunt < dump.sql`. Mail and CAPTCHA require separate configuration. The original mail credentials were removed from this copy.
