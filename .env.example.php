<?php

/**
 * @copyright [Your company or name]
 * @license   [License of your project]
 */

declare(strict_types=1);

// Copy to .env.php (done automatically by "composer create-project") and adjust it per environment.
// Never commit .env.php.
return [
    'defaultErrorReporting' => E_ALL,
    'defaultTimeZone' => 'Europe/Zurich',
    // Requests for other host names are rejected
    'allowedDomains' => [
        'my-project.ddev.site',
    ],
    'logEmailRecipient' => 'error@example.com',
    // true only while developing: the error pages then show details of the exception. Keep it false in production.
    'debug' => false,
    'robots' => 'noindex,nofollow',
    // Optional, default: the value of debug. Without checks (production), clear app/cache/v[0-9]*/ on every deployment
    // 'checkTemplateChanges' => false,
    // Optional, default 'enforce' (keep it in production). Locally or on stage 'reportOnly': the browser only reports
    // CSP violations. 'off' only with 'debug' => true
    // 'csp' => 'reportOnly',
];
