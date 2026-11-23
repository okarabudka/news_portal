# News Portal

[![CI](https://github.com/okarabudka/news_portal/actions/workflows/ci.yml/badge.svg)](https://github.com/okarabudka/news_portal/actions/workflows/ci.yml)

A small news site with comments in plain PHP, without a framework. I wrote it in February–March 2017 as a junior
developer and refactored it in 2026, step by step and in small commits, to the way I would build it today: PHP 8.5,
strict types, repositories, dependency injection, output escaping, CSRF protection, an admin login, tests, PHPStan at
level max and CI. One command starts it with a seeded database.

## Why it exists

It is a refactoring case study. The 2017 code is kept as the tag
[`2017-original`](https://github.com/okarabudka/news_portal/tree/2017-original); the full change is one click away:
[compare `2017-original` with `main`](https://github.com/okarabudka/news_portal/compare/2017-original...main).

The interesting part is not the final code but the path to it. Every commit is one refactoring step that keeps the
site working, the way legacy code is changed in real projects: first a safety net, then the security holes, then the
structure, then the tooling. The table under [Refactoring steps](#refactoring-steps) links each problem in the 2017
code to the commit that solved it and says why.

## What you get

**A working site in one command.** `make up` builds a PHP 8.5 image, installs the Composer dependencies, starts
MariaDB 11.4 with the schema and demo news and comments, and waits until the site answers. You only need Docker and
make.

**The features of 2017, made safe.** A news list, article pages with comments, a comment form with validation and
messages per field, and an admin who can add news and delete news or single comments. Every value in the HTML is
escaped, every form carries a CSRF token, changes happen only via POST, and only the document root `public/` is served.

**Tests and checks.** PHPUnit unit tests for the router, request, escaping, validation and security classes, and
integration tests that run the repositories and whole requests on SQLite. An HTTP smoke test against the running
stack. PHPStan at level max over code, tests and templates, PHP CS Fixer with PER-CS, and in GitHub Actions also the
Docker smoke test and a secret scan.

## How to use it

```bash
git clone https://github.com/okarabudka/news_portal.git && cd news_portal
make up
```

Open http://localhost:8080. To add or delete news and delete comments, log in via **Admin login** with the demo
administrator from `.env.example`:

| Username | Password              |
|----------|-----------------------|
| `admin`  | `demo-admin-password` |

If port 8080 is taken, change `HTTP_PORT` in `.env` and run `make up` again. `.env` is created from `.env.example` on
the first run; an empty `ADMIN_PASSWORD` disables the login.

### Day-to-day work

| Target       | What it does                                                                |
|--------------|-----------------------------------------------------------------------------|
| `make up`    | Build the image, install dependencies, start the app and the seeded MariaDB |
| `make down`  | Stop and remove containers (the database volume is kept)                    |
| `make clean` | Also delete the database volume, so the next `make up` seeds again          |
| `make logs`  | Follow the container logs                                                   |
| `make sh`    | Open a shell in the app container                                           |
| `make smoke` | Run the HTTP smoke test against the running stack                           |
| `make test`  | Run the PHPUnit tests                                                       |
| `make stan`  | Run PHPStan                                                                 |
| `make cs`    | Check code style                                                            |
| `make fix`   | Fix code style                                                              |
| `make check` | Code style, PHPStan and tests                                               |
| `make help`  | List all targets                                                            |

## Refactoring steps

In order of the commits. Each step left the site working; from step 4 on, the smoke test proved it.

| # | Problem in the 2017 code | What was done | Why | Commit |
|---|--------------------------|---------------|-----|--------|
| 1 | Seven empty `controllers/test*.php` classes from practising Git | Deleted | Dead code makes every reader wonder what it is for | [b782342](https://github.com/okarabudka/news_portal/commit/b7823427ac8c0802ba3f8bdbb85c72506877177d) |
| 2 | Database credentials (`root`, empty password) in a committed PHP file; PDO errors silently ignored | Settings from `DB_*` environment variables, PDO in exception mode, `utf8mb4` | Secrets and environment-specific values do not belong in the repository; a failed query must not go unnoticed | [bc77788](https://github.com/okarabudka/news_portal/commit/bc77788f3b2f225c114ff7f9733d4017d6e52cf6) |
| 3 | No schema dump, no way to start the project | Docker Compose with PHP 8.5 and MariaDB, `database/schema.sql` reconstructed from the queries, demo seed, `make up`; comments are deleted with their article by a foreign key | A project nobody can run cannot be reviewed or changed safely | [e60f995](https://github.com/okarabudka/news_portal/commit/e60f995cd3d4808bf4521b1bd409268bf77a4316) |
| 4 | No tests, and the code (statics, globals, `exit`) is not unit-testable | A curl-based smoke test that pins the visible behaviour first | Characterisation tests before refactoring: change the structure only under a safety net | [8b219c3](https://github.com/okarabudka/news_portal/commit/8b219c3180514acca435fa1b6e89b0e48b578ebe) |
| 5 | Route patterns not anchored and a single-quoted `'~$uri_pattern~'`: the empty home pattern matched every URI, most pages worked by accident, `/` crashed with "Class Controller not found" | Anchored patterns on the path without the query string, 404 for unknown paths | Routing must be exact; accidental behaviour breaks with the next route | [ef0d992](https://github.com/okarabudka/news_portal/commit/ef0d99275b5293cd11823aeea1e72f30969cfccb) |
| 6 | Leftover debug `echo` before `header('Location')`: no redirect after a comment, a reload posted it again | Post/Redirect/Get with 303 to the article, errors start as an array | A form must not be submitted twice by a reload | [3c5cbba](https://github.com/okarabudka/news_portal/commit/3c5cbba0ec0237cdb9f4f16e2aff079e469811a6) |
| 7 | **Stored XSS:** comments and news were printed unescaped | One `e()` helper (`htmlspecialchars`, `ENT_QUOTES`, UTF-8) used for every printed value | The most severe hole first: any visitor could run JavaScript in every reader's browser | [920951b](https://github.com/okarabudka/news_portal/commit/920951bee6220fa424143f8ea59d8b5c432a3e20) |
| 8 | One query built SQL by string concatenation | Prepared statement with a bound parameter | One simple rule, no user value is ever part of SQL text, instead of relying on an earlier `intval()` | [a2ec859](https://github.com/okarabudka/news_portal/commit/a2ec8599e88fd71df00a0435eb80544620588615) |
| 9 | UI mixed Russian, slang ("Аффтор") and English; lorem ipsum, dead links, broken images, unbalanced tags | English texts, template placeholders removed, absolute asset paths | The interface is the first thing a user sees | [b768604](https://github.com/okarabudka/news_portal/commit/b7686045224ed9015daa6a301a5a512cce4c1a23) |
| 10 | Classes loaded with `include_once` and a `file_exists()` guess in the router | Composer, PSR-4 namespace `Okarabudka\NewsPortal` | Standard autoloading, and the basis for dev tools | [c376abf](https://github.com/okarabudka/news_portal/commit/c376abf2e1a2f9b175eaca08e761e1b0e5f0ce74) |
| 11 | The project root was the web root: `/.env` and `/database/seed.sql` were downloadable | Only `public/` (front controller and assets) is served | Code, configuration and secrets must not be reachable by URL | [bcb3ef3](https://github.com/okarabudka/news_portal/commit/bcb3ef3a1fa2ec0208aa75d68b5276e34bc450cf) |
| 12 | No types; missing form fields raised notices; an unknown id rendered an empty page | `declare(strict_types=1)`, native parameter and return types, one input helper, 404 for unknown articles | Type errors surface where they happen instead of as odd output | [1fe10df](https://github.com/okarabudka/news_portal/commit/1fe10dfafc4fa424689af080d96ae41d49829b3b) |
| 13 | Static models opened a new connection per call via `Db::getConnection()` and the global `ROOT` | **Extract Class** and **Replace Global with Dependency Injection:** `NewsRepository`, `CommentRepository` with one injected PDO, a single composition root | Dependencies become visible and replaceable, which makes the code testable | [8a86d35](https://github.com/okarabudka/news_portal/commit/8a86d354faefc9d3536fe1469119676548000b95) |
| 14 | Views indexed raw rows by column name | **Replace Array with Object:** immutable `News` and `Comment` with typed properties and `DateTimeImmutable` | A renamed column now fails in one place and in static analysis, not silently in a template | [f08cd77](https://github.com/okarabudka/news_portal/commit/f08cd77e406b59e1f02c2f027bdbd96310d6348a) |
| 15 | Controllers read `$_POST`, called `header()` and `exit`, included templates; no 405, PHP errors shown in the page | `Request`/`Response` objects, a route table per HTTP method with `{id}` placeholders, a `View` with one layout, a `Kernel` that logs errors and answers 500 | Code that returns values instead of producing side effects can be tested and reasoned about | [367646a](https://github.com/okarabudka/news_portal/commit/367646a3d8acb0437ab3f0f221f07fb69d1ab7ca) |
| 16 | The comment form checked only two fields for emptiness, never showed the errors, and lost the input | **Introduce Parameter Object:** `CommentForm` and `NewsForm` with a small `Validator` (required, length, email, http(s)-only URL); 422 with a message per field and the input kept | Validation belongs next to the data it checks; users need to see what to fix | [3aeb501](https://github.com/okarabudka/news_portal/commit/3aeb50104e35f6ebf0a8777c28a2508c474fda7b) |
| 17 | **No CSRF protection:** any site could post comments or delete news in a visitor's name | Synchronizer token per session, checked centrally for every POST with `hash_equals`; HttpOnly, SameSite session cookie | A central check cannot be forgotten by a single action | [18d84bb](https://github.com/okarabudka/news_portal/commit/18d84bb9ea21484735b71f2a59eb1de4a49e046c) |
| 18 | **No authentication:** anyone could create news and delete any article | Admin login from environment variables (constant-time comparison, new session id on login and logout, disabled without a password); creating and deleting news and deleting single comments only for the admin and only via POST | Destructive actions need an authorised user and must never be triggered by a link | [a955fb7](https://github.com/okarabudka/news_portal/commit/a955fb75f6672a34d7a9fa0dc01d58321fcd1851) |
| 19 | No automated tests | PHPUnit: unit tests for router, request, escaping, validation, CSRF and login; integration tests for repositories and whole requests on SQLite | Fast tests without a database or network document and protect the behaviour | [6dab62e](https://github.com/okarabudka/news_portal/commit/6dab62efd272c1ee33b3c238738e4c655d367034) |
| 20 | No static analysis, no code style | PHPStan level max (strict and PHPUnit rules) over code, tests and templates; PHP CS Fixer with PER-CS | Machines check what reviewers should not have to | [cf38e45](https://github.com/okarabudka/news_portal/commit/cf38e45907b37ee7eb03d8f6c007bd4854f5d95d) |
| 21 | Nothing ran the checks automatically | GitHub Actions: quality job, Docker smoke test with `make up`, gitleaks | Every push is verified the same way | [14bfaf2](https://github.com/okarabudka/news_portal/commit/14bfaf297f1200b4952689e642c32ed65f9cdabe) |

Kept on purpose: the 2017 URLs (`/news/view/<id>`, `/news/create/new`, `/news/delete/<id>`), the page design (the
free "Illusion" template by OS Templates) and the list order (oldest news first, at most ten), so the change stays a
refactoring and not a rewrite.

## Architecture

```
public/index.php ─▶ Request::fromGlobals() ─▶ Kernel::handle() ─▶ CSRF check for POST ─▶ Router
                                                                                          │
     NewsController / AuthController (admin-only routes guarded) ─▶ repositories ─▶ PDO ─▶ MariaDB
                    │
                    └─▶ View: template + layout, values escaped with e() ─▶ Response::send()
```

| Path                | Contents                                                                                |
|---------------------|-----------------------------------------------------------------------------------------|
| `public/`           | Front controller and assets; the only directory the web server serves                  |
| `src/Kernel.php`    | Composition root: creates the services, declares the routes, CSRF check, error handling |
| `src/Http/`         | `Request`, `Response`, `Router`                                                         |
| `src/Controller/`   | `NewsController` (list, article, comments, create, delete), `AuthController` (login)    |
| `src/News/`, `src/Comment/` | Value objects, form objects with validation, repositories                       |
| `src/Validation/`   | `Validator`                                                                             |
| `src/Security/`     | `CsrfToken`, `AdminAuth`                                                                |
| `src/Session/`      | `Session` interface and the native PHP session                                          |
| `src/View/`         | `View` renderer; `src/functions.php` holds the `e()` escaper                            |
| `views/`            | Templates and the layout                                                                |
| `database/`         | `schema.sql` and `seed.sql`, loaded into an empty MariaDB volume                        |
| `tests/`            | Unit and integration tests, `smoke.sh` for the running stack                            |
| `docker/`           | PHP 8.5 image (built-in web server) and PHP settings                                    |

## Testing

```bash
make test    # PHPUnit, in a container, no database needed
make smoke   # HTTP checks against the stack started with make up
make check   # code style, PHPStan and PHPUnit
```

The integration tests use an in-memory SQLite database with the same tables as `database/schema.sql`
(`tests/Support/SqliteDatabase.php`) and an in-memory session, and send whole requests through the `Kernel`: real
routes, controllers, templates and repositories. The smoke test posts comments, checks escaping, validation, CSRF
rejection and the access rules, and runs the admin flow when `ADMIN_PASSWORD` is set.

## Screenshots

| Home page | Article with comments |
|-----------|-----------------------|
| ![Home page](docs/screenshots/home.png) | ![Article with comments](docs/screenshots/article.png) |

## Status

Maintained as a refactoring case study.

## License

MIT, see [LICENSE](LICENSE).
