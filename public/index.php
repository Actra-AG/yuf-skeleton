<?php

/**
 * @copyright [Your company or name]
 * @license   [License of your project]
 */

declare(strict_types=1);

use actra\yuf\App;
use actra\yuf\core\BaseView;
use actra\yuf\core\ViewContext;
use actra\yuf\core\ViewMap;
use app\view\frontend\IndexView;

require __DIR__ . '/../vendor/autoload.php';

// Reads .env.php and creates missing app/ directories; Composer loads the classes of yuf and of app/
App::fromEnvironment(envFilePath: __DIR__ . '/../.env.php', copyrightYear: 2026)
    ->withLanguage(code: 'en', locale: 'en_US.UTF-8')
    // Explicit ViewMap: maps the file name "index" to app\view\frontend\IndexView (any class name, constructor
    // dependencies possible). "/" shows it; "/index.html" redirects to "/"
    ->withHtmlRoute(
        path: '/',
        viewGroup: 'frontend',
        requiresLogin: false,
        viewFactory: new ViewMap()->add(
            fileTitle: 'index',
            create: fn(ViewContext $context): BaseView => new IndexView(context: $context),
        ),
    )
    // Automatic detection by file name (no viewFactory, nothing registered): /auto/<name>.html uses the class
    // app\view\auto\php\<name>. requiresView: false also shows html/<name>.html without such a class; the default
    // (true) answers 404. Only for routes whose content files are all public: without view, nothing checks access
    ->withHtmlRoute(
        path: '/auto/',
        viewGroup: 'auto',
        requiresLogin: false,
        defaultFileTitle: 'welcome',
        requiresView: false,
    )
    // No PHP session needed for this example. A project with login keeps the session when links from other sites
    // (webmail, chat) are opened:
    //   ->withFileSessions(sessionSettings: new SessionSettings(
    //       sameSiteMode: SameSiteModeEnum::LAX_WITH_STRICT_COMPANION,
    //   ))
    // (session cookie "__Host-<individualName or PHPSESSID>") and guards its routes: ->withStrictContextByDefault()
    // before the routes (backend-only projects) or requiresStrictContext: true per route; such links then get
    // app/error_docs/continue.html. Routes that receive posts from other sites (identity provider, payment provider)
    // need acceptsCrossSitePost: true. See vendor/actra/yuf/docs/session-and-login.md, section "Session cookie and
    // links from other sites". The routes of its login area set requiresLogin: true (other public pages of the route,
    // e.g. the password reset, in publicFileTitles:).
    ->withoutSession()
    ->run();
