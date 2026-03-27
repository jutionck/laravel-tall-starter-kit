SHELL := /bin/bash

CORE_DIR ?= tall_starter_kit

.PHONY: cpanel-package cpanel-package-skip-build

# Build and package for cPanel (Shared Hosting)
cpanel-package:
	@echo "1. Installing composer dependencies (no-dev)..."
	composer install --optimize-autoloader --no-dev
	@echo "2. Building frontend assets..."
	npm install && npm run build
	@echo "3. Creating zip archive for cPanel (excluding unnecessary files)..."
	zip -r $(CORE_DIR)-cpanel.zip . -x "*.git*" "*.env" "node_modules/*" "tests/*" "storage/framework/cache/data/*" "storage/logs/*"
	@echo "✅ Packaged successfully: $(CORE_DIR)-cpanel.zip"

cpanel-package-skip-build:
	@echo "1. Creating zip archive for cPanel (excluding unnecessary files)..."
	zip -r $(CORE_DIR)-cpanel.zip . -x "*.git*" "*.env" "node_modules/*" "tests/*" "storage/framework/cache/data/*" "storage/logs/*"
	@echo "✅ Packaged successfully: $(CORE_DIR)-cpanel.zip"
