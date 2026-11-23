-- Schema reconstructed from the queries in the 2017 code; the original dump was never committed.

CREATE TABLE news (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title         VARCHAR(255) NOT NULL,
    short_content TEXT         NOT NULL,
    content       TEXT         NOT NULL,
    author_name   VARCHAR(100) NOT NULL,
    date          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE comments (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    post_id        INT UNSIGNED NOT NULL,
    comment_text   TEXT         NOT NULL,
    author         VARCHAR(100) NOT NULL,
    author_mail    VARCHAR(255) NOT NULL,
    author_website VARCHAR(255) NOT NULL DEFAULT '',
    date           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY comments_post_id (post_id),
    CONSTRAINT comments_post_id_fk FOREIGN KEY (post_id) REFERENCES news (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
