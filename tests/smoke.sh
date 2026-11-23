#!/usr/bin/env bash
# HTTP smoke test against the running stack: the safety net for refactoring without unit tests.
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:${HTTP_PORT:-8080}}"

fail() { echo "FAIL: $*" >&2; exit 1; }

# expect PATH TEXT: GET must succeed and the page must contain TEXT.
expect() {
    local body
    body=$(curl -fsS "$BASE_URL$1") || fail "GET $1"
    grep -qF -- "$2" <<<"$body" || fail "GET $1 does not contain: $2"
}

expect / 'City library opens a new reading hall'
expect '/news/index?page=1' 'City library opens a new reading hall'
expect /news/view/1 'Great news, the old hall was always full'
expect /news/create/new 'name="title"'

expect /styles/layout.css '#header'

for path in /no/such/page /news/view/999999 /.env /database/seed.sql /composer.json; do
    status=$(curl -s -o /dev/null -w '%{http_code}' "$BASE_URL$path")
    [ "$status" = 404 ] || fail "$path returns $status, expected 404"
done

marker="Smoke comment $(date +%s%N)"
status=$(curl -sS -o /dev/null -w '%{http_code} %{redirect_url}' -d name=Smoke -d email=smoke@example.com -d url= \
    --data-urlencode "comment=$marker" -d submit=1 "$BASE_URL/news/view/1") || fail 'POST comment'
[ "$status" = "303 $BASE_URL/news/view/1#comments" ] || fail "POST comment answered '$status', expected a redirect to the article"
expect /news/view/1 "$marker"

# Stored XSS: markup in a comment must come back escaped.
curl -sS -o /dev/null -d name=Smoke -d email=smoke@example.com -d url= \
    --data-urlencode "comment=<script>alert('$marker')</script>" "$BASE_URL/news/view/1" || fail 'POST comment'
expect /news/view/1 "&lt;script&gt;alert(&#039;$marker&#039;)&lt;/script&gt;"

# An invalid comment is not saved; the form comes back with the error and the typed values.
body=$(curl -sS -w '\n%{http_code}' -d name=Smoke -d email=not-an-email -d url= \
    --data-urlencode "comment=Invalid $marker" "$BASE_URL/news/view/1") || fail 'POST invalid comment'
[ "$(tail -n1 <<<"$body")" = 422 ] || fail 'invalid comment is not answered with 422'
grep -qF 'Enter a valid email address.' <<<"$body" || fail 'validation error is not shown'
grep -qF "Invalid $marker</textarea>" <<<"$body" || fail 'typed comment is not kept'

echo "Smoke test passed: $BASE_URL"
