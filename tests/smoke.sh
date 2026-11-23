#!/usr/bin/env bash
# HTTP smoke test against the running stack: pages, a posted comment and the security checks.
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:${HTTP_PORT:-8080}}"
JAR=$(mktemp)
trap 'rm -f "$JAR"' EXIT

fail() { echo "FAIL: $*" >&2; exit 1; }

# expect PATH TEXT: GET (with the session cookie) must succeed and the page must contain TEXT.
expect() {
    local body
    body=$(curl -fsS -b "$JAR" -c "$JAR" "$BASE_URL$1") || fail "GET $1"
    grep -qF -- "$2" <<<"$body" || fail "GET $1 does not contain: $2"
}

# csrf PATH: the CSRF token from the form on PATH, read with the session cookie.
csrf() {
    curl -fsS -b "$JAR" -c "$JAR" "$BASE_URL$1" | sed -n 's/.*name="_csrf" value="\([0-9a-f]*\)".*/\1/p' | head -n1
}

# submit PATH ARGS...: POST with the session cookie; prints "status redirect_url" and the body.
submit() {
    local path=$1
    shift
    curl -sS -b "$JAR" -c "$JAR" -w '\n%{http_code} %{redirect_url}' "$@" "$BASE_URL$path"
}

expect / 'City library opens a new reading hall'
expect '/news/index?page=1' 'City library opens a new reading hall'
expect /news/view/1 'Great news, the old hall was always full'
expect /styles/layout.css '#header'

for path in /no/such/page /news/view/999999 /.env /database/seed.sql /composer.json; do
    status=$(curl -s -o /dev/null -w '%{http_code}' "$BASE_URL$path")
    [ "$status" = 404 ] || fail "$path returns $status, expected 404"
done

marker="Smoke comment $(date +%s%N)"
token=$(csrf /news/view/1)
[ -n "$token" ] || fail 'comment form has no CSRF token'

result=$(submit /news/view/1 -d _csrf="$token" -d name=Smoke -d email=smoke@example.com -d url= \
    --data-urlencode "comment=$marker")
[ "$(tail -n1 <<<"$result")" = "303 $BASE_URL/news/view/1#comments" ] || fail "POST comment did not redirect to the article"
expect /news/view/1 "$marker"

# Stored XSS: markup in a comment must come back escaped.
submit /news/view/1 -d _csrf="$token" -d name=Smoke -d email=smoke@example.com -d url= \
    --data-urlencode "comment=<script>alert('$marker')</script>" >/dev/null
expect /news/view/1 "&lt;script&gt;alert(&#039;$marker&#039;)&lt;/script&gt;"

# An invalid comment is not saved; the form comes back with the error and the typed values.
result=$(submit /news/view/1 -d _csrf="$token" -d name=Smoke -d email=not-an-email -d url= \
    --data-urlencode "comment=Invalid $marker")
[ "$(tail -n1 <<<"$result")" = '422 ' ] || fail 'invalid comment is not answered with 422'
grep -qF 'Enter a valid email address.' <<<"$result" || fail 'validation error is not shown'
grep -qF "Invalid $marker</textarea>" <<<"$result" || fail 'typed comment is not kept'

# CSRF: a POST without the session's token is rejected and nothing is saved.
status=$(curl -s -o /dev/null -w '%{http_code}' -d name=Forged -d email=forged@example.com \
    --data-urlencode "comment=Forged $marker" "$BASE_URL/news/view/1")
[ "$status" = 403 ] || fail "POST without CSRF token returns $status, expected 403"
body=$(curl -fsS "$BASE_URL/news/view/1") || fail 'GET /news/view/1'
if grep -qF "Forged $marker" <<<"$body"; then fail 'forged comment was saved'; fi

# Admin-only actions: guests are sent to the login page or refused, and nothing is deleted.
status=$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$BASE_URL/news/create/new")
[ "$status" = "303 $BASE_URL/login" ] || fail "guest opening the create form got '$status', expected a redirect to /login"
result=$(submit /news/delete/1 -d _csrf="$token")
[ "$(tail -n1 <<<"$result")" = '403 ' ] || fail 'guest could delete news'
expect /news/view/1 'City library opens a new reading hall'

result=$(submit /login -d _csrf="$token" -d username="${ADMIN_USERNAME:-admin}" -d password=wrong)
[ "$(tail -n1 <<<"$result")" = '401 ' ] || fail 'wrong password was accepted'

if [ -z "${ADMIN_PASSWORD:-}" ]; then
    echo "Smoke test passed without admin checks (ADMIN_PASSWORD not set): $BASE_URL"
    exit 0
fi

result=$(submit /login -d _csrf="$token" -d username="${ADMIN_USERNAME:-admin}" -d password="$ADMIN_PASSWORD")
[ "$(tail -n1 <<<"$result")" = "303 $BASE_URL/" ] || fail 'admin login failed'
token=$(csrf /news/create/new)

result=$(submit /news/create/new -d _csrf="$token" -d author_name=Smoke --data-urlencode "title=News $marker" \
    -d short_content=Summary -d content=Text)
article=$(tail -n1 <<<"$result" | sed -n 's#^303 \(.*\)$#\1#p')
[ -n "$article" ] || fail 'admin could not create news'
expect "${article#"$BASE_URL"}" "News $marker"

comment_id=$(curl -fsS -b "$JAR" "$BASE_URL/news/view/1" | grep -o '/comments/[0-9]*/delete' | tail -n1 | tr -dc 0-9)
[ -n "$comment_id" ] || fail 'admin sees no delete button for comments'
result=$(submit "/comments/$comment_id/delete" -d _csrf="$token")
[ "$(tail -n1 <<<"$result")" = "303 $BASE_URL/news/view/1#comments" ] || fail 'admin could not delete a comment'

result=$(submit "/news/delete/${article##*/}" -d _csrf="$token")
[ "$(tail -n1 <<<"$result")" = "303 $BASE_URL/" ] || fail 'admin could not delete news'
status=$(curl -s -o /dev/null -w '%{http_code}' "$article")
[ "$status" = 404 ] || fail 'deleted news is still shown'

echo "Smoke test passed: $BASE_URL"
