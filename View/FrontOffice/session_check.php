<?php

function verifierSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
