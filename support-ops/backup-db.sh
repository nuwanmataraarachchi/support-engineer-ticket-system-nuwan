
#!/bin/bash

set -euo pipefail

# Project directories
PROJECT_DIR="$(cd "$(dirname "$0")/ticket-system-main" && pwd)"
BACKUP_DIR="$(dirname "$0")/backups"
ENV_FILE="$PROJECT_DIR/.env"

# Backup timestamp
TIMESTAMP=$(date +"%Y-%m-%d_%H-%M-%S")

# Check environment file
if [ ! -f "$ENV_FILE" ]; then
    echo "ERROR: Laravel .env file not found."
    exit 1
fi

# Read values from Laravel .env
get_env() {
    local value
    value=$(grep -E "^$1=" "$ENV_FILE" | tail -n 1 | cut -d '=' -f 2- || true)

    value="${value%\"}"
    value="${value#\"}"
    value="${value%\'}"
    value="${value#\'}"

    echo "$value"
}

DB_CONNECTION=$(get_env DB_CONNECTION)
DB_HOST=$(get_env DB_HOST)
DB_PORT=$(get_env DB_PORT)
DB_DATABASE=$(get_env DB_DATABASE)
DB_USERNAME=$(get_env DB_USERNAME)
DB_PASSWORD=$(get_env DB_PASSWORD)

# Validate database configuration
if [ "$DB_CONNECTION" != "mysql" ]; then
    echo "ERROR: This script requires MySQL."
    exit 1
fi

if [ -z "$DB_DATABASE" ] || [ -z "$DB_USERNAME" ]; then
    echo "ERROR: Database name or username is missing."
    exit 1
fi

# Check mysqldump availability
if ! command -v mysqldump >/dev/null 2>&1; then
    echo "ERROR: mysqldump command not found."
    exit 1
fi

# Create backup directory
mkdir -p "$BACKUP_DIR"

BACKUP_FILE="$BACKUP_DIR/${DB_DATABASE}_${TIMESTAMP}.sql"
TEMP_FILE="${BACKUP_FILE}.tmp"

# Database backup
export MYSQL_PWD="$DB_PASSWORD"

if mysqldump \
    -h "${DB_HOST:-127.0.0.1}" \
    -P "${DB_PORT:-3306}" \
    -u "$DB_USERNAME" \
    --single-transaction \
    "$DB_DATABASE" > "$TEMP_FILE"; then

    mv "$TEMP_FILE" "$BACKUP_FILE"
    echo "Database backup completed successfully!"
    echo "Backup file: $BACKUP_FILE"

else
    rm -f "$TEMP_FILE"
    echo "ERROR: Database backup failed."
    unset MYSQL_PWD
    exit 1
fi

unset MYSQL_PWD
