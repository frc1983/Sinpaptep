<?php

return [
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => app_env('COOKIE_VALIDATION_KEY_FRONTEND', ''),
        ],
    ],
];
