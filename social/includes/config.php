<?php
// Global configuration for the Social platform

// Database credentials - update for your local MySQL
const DB_HOST = 'localhost';
const DB_NAME = 'social_platform';
const DB_USER = 'root';
const DB_PASS = '';

// File upload limits
const MAX_PROFILE_IMAGE_BYTES = 5 * 1024 * 1024; // 5MB
const MAX_POST_IMAGE_BYTES = 8 * 1024 * 1024; // 8MB

// Allowed image MIME types
const ALLOWED_IMAGE_MIME_TYPES = [
    'image/jpeg',
    'image/png',
    'image/gif'
];

// Password reset token lifetime (in seconds)
const PASSWORD_RESET_TTL = 60 * 60; // 1 hour

// App name
const APP_NAME = 'Social';

// Whether to show debug errors (development only)
const APP_DEBUG = true;

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Compute project root directory
function project_root(): string {
    return realpath(__DIR__ . '/..');
}

// Resolve a path relative to project root
function path_join(string $relative): string {
    return project_root() . '/' . ltrim($relative, '/');
}

// Simple helper to escape output
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Basic URL helper (assumes files are accessed directly under this folder)
function url(string $path = ''): string {
    // Using relative linking keeps things portable in assignments
    return ltrim($path, '/');
}
