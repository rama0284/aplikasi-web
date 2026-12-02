#!/usr/bin/env bash
set -euo pipefail

echo "==> Building frontend assets (Vite)"
npm ci
npm run build
