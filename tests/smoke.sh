#!/usr/bin/env bash
# HTTP smoke test against the running stack: the safety net for refactoring without unit tests.
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:${HTTP_PORT:-8080}}"

fail() { echo "FAIL: $*" >&2; exit 1; }

page() { curl -fsS "$BASE_URL$1" || fail "GET $1"; }

page /news/index | grep -q 'City library opens a new reading hall' || fail 'news list'
page /news/view/1 | grep -q 'Great news, the old hall was always full' || fail 'article with comments'
page /news/create/new | grep -q 'name="title"' || fail 'create form'

marker="Smoke comment $(date +%s%N)"
curl -sS -o /dev/null -d name=Smoke -d email=smoke@example.com -d url= \
    --data-urlencode "comment=$marker" -d submit=1 "$BASE_URL/news/view/1" || fail 'POST comment'
page /news/view/1 | grep -q "$marker" || fail 'posted comment is shown'

echo "Smoke test passed: $BASE_URL"
