# Attendance

This is a dockerized version of my attendance web app.

## Prerequisites

Ensure Docker is installed: [Docker Desktop](https://www.docker.com/products/docker-desktop/)

## Start the Docker containers:

```
docker-compose up -d
```

Now, your Laravel project should be up and running on port 8080. You can access it in your web browser at `http://localhost:8080` and access phpMyAdmin at `http://localhost:8081`.

## Database

Run any migrations you might have :

```
docker exec -it attendance-app php artisan migrate --force
```

As well as any seed you might have :

```
docker exec -it attendance-app php artisan db:seed
```

## Stop the Docker containers:

```
docker-compose stop
```

## Author

- 54915 - Yahya OUAMAR
