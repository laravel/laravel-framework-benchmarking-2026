#!/bin/sh
set -eu

# Bee generates and compiles its migration runner; it needs Go and module access.
command -v go >/dev/null 2>&1 || {
    echo "bee migrate requires Go; set GO_FULL_IMAGE=true in Laravel Cloud." >&2
    exit 1
}

# Cloud runs as an unprivileged user; keep compiler caches on writable storage.
export GOMODCACHE="${GOMODCACHE:-/tmp/chirper-gomod-cache}"
export GOCACHE="${GOCACHE:-/tmp/chirper-gobuild-cache}"

# Do not enable shell tracing: the DSN contains credentials.
dsn="$(./bin/mysql-dsn)"
exec ./bin/bee migrate -driver=mysql -conn="$dsn"
