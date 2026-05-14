<?php

/**
 * BoNotes root entrypoint fallback.
 *
 * Allows /bonotes_local/ to work by forwarding to public/index.php
 * even if root-level rewrite rules are not applied.
 */

require __DIR__ . '/public/index.php';