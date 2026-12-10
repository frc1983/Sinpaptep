<?php

// Sessões em pasta própria (evita falhas do diretório de sessão compartilhado)
$sessionDir = dirname(__DIR__) . '/runtime/sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0775, true);
}
