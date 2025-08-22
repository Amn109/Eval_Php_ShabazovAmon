<?php

function sanitize(string $s): string {
    return htmlspecialchars(trim($s), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void {
    header('Location : ' . $url);
    exit;
}