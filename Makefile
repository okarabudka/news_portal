# Makefile — local Docker workflow. Run `make help` for the list of targets.

SHELL := /bin/bash
.DEFAULT_GOAL := help

COMPOSE := docker compose
# Run as the host user so files written into the mounted project stay editable; -T works without a TTY (CI).
RUN := $(COMPOSE) run --rm --no-deps -T -u $(shell id -u):$(shell id -g) app

.PHONY: help env up down clean logs sh install smoke test stan cs fix check

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## ' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-8s\033[0m %s\n", $$1, $$2}'

env: ## Create .env from .env.example (skipped if present)
	@test -f .env || cp .env.example .env

up: env ## Build the image, install dependencies, start the app and a seeded MariaDB
	$(COMPOSE) build
	@$(MAKE) --no-print-directory install
	$(COMPOSE) up -d --wait
	@echo "App: http://localhost:$$(sed -n 's/^HTTP_PORT=//p' .env)"

down: ## Stop and remove containers (the database volume is kept)
	$(COMPOSE) down

clean: ## Stop containers and delete the database volume, so the next `make up` seeds again
	$(COMPOSE) down --volumes

logs: ## Follow the container logs
	$(COMPOSE) logs -f

sh: ## Open a shell in the app container
	$(COMPOSE) exec app bash

install: ## Install Composer dependencies
	$(RUN) composer install --no-interaction --no-progress

smoke: ## Run the HTTP smoke test against the running stack
	set -a && . ./.env && set +a && tests/smoke.sh

test: ## Run the PHPUnit tests (SQLite in memory, no database container needed)
	$(RUN) composer test

stan: ## Run PHPStan (level max, src and tests)
	$(RUN) composer stan

cs: ## Check code style (PHP CS Fixer, PER-CS, dry run)
	$(RUN) composer cs

fix: ## Fix code style (PHP CS Fixer)
	$(RUN) composer fix

check: cs stan test ## Run all checks: code style, static analysis, tests
