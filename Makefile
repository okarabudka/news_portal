# Makefile — local Docker workflow. Run `make help` for the list of targets.

SHELL := /bin/bash
.DEFAULT_GOAL := help

COMPOSE := docker compose

.PHONY: help env up down clean logs sh smoke

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-8s\033[0m %s\n", $$1, $$2}'

env: ## Create .env from .env.example (skipped if present)
	@test -f .env || cp .env.example .env

up: env ## Build and start the app and a seeded MariaDB
	$(COMPOSE) up -d --build --wait
	@echo "App: http://localhost:$$(sed -n 's/^HTTP_PORT=//p' .env)"

down: ## Stop and remove containers (the database volume is kept)
	$(COMPOSE) down

clean: ## Stop containers and delete the database volume, so the next `make up` seeds again
	$(COMPOSE) down --volumes

logs: ## Follow the container logs
	$(COMPOSE) logs -f

sh: ## Open a shell in the app container
	$(COMPOSE) exec app bash

smoke: ## Run the HTTP smoke test against the running stack
	HTTP_PORT=$$(sed -n 's/^HTTP_PORT=//p' .env) tests/smoke.sh
