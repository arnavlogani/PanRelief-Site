#!/usr/bin/env bash
# Serve the local site at http://localhost:8881 (Ctrl-C to stop).
cd "$(dirname "$0")" && exec php -d memory_limit=512M -S localhost:8881 -t site router.php
