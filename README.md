# Coding-Test
## Prerequisites
- Docker Desktop (or Docker Engine) + Docker Compose v2
- Ports available on your machine:
    - `8080` (app)

---

## Project structure (high level)
* backend/ # Symfony application 
* frontend/ # Vue application
* docker/ # nginx configs
* docker-compose.yml

## Run the project

### Build and start containers
```bash
docker compose up -d --build
```
## Wait until backend set up dependencies and frontend load carriers