#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"

PHP_BIN="$(command -v php || true)"
MYSQL_BIN="$(command -v mysql || true)"

if [[ -z "$PHP_BIN" ]]; then
  echo "PHP is required but not available in PATH." >&2
  exit 1
fi

if [[ -z "$MYSQL_BIN" ]]; then
  echo "MySQL client is required but not available in PATH." >&2
  exit 1
fi

cd "$PROJECT_DIR"

for file in \
  config/database.php \
  index.php \
  add-candidate.php \
  includes/candidate-photo.php \
  vote.php \
  results.php \
  candidates.php; do
  php -l "$file" >/dev/null
  echo "Syntax OK: $file"
done

mysql -uroot -S /tmp/school-dev-mysql/mysqld.sock -e "USE university_election; SELECT COUNT(*) AS candidate_count FROM candidates; SELECT COUNT(*) AS vote_count FROM votes;" >/tmp/ajax_voting_test_output.txt

echo "Database check OK"
cat /tmp/ajax_voting_test_output.txt
