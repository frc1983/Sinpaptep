<?php

// Locaweb bloqueia memória executável: o PCRE JIT falha no 1º preg_match
// de cada processo PHP e o Yii converte o warning em erro 500.
ini_set('pcre.jit', '0');

require __DIR__ . '/load-env.php';

Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('@backend', dirname(dirname(__DIR__)) . '/backend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');
