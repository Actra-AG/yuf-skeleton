# Views and pages

How the example routes in `public/index.php` find their views, and how to add a page. Details of yuf:
[views.md](../vendor/actra/yuf/docs/views.md), [templates.md](../vendor/actra/yuf/docs/templates.md).

## How a request is handled

`public/index.php` has two routes that show both ways to find the view of a page:

- `/` with a `ViewMap`: each view is registered explicitly. Views can have any class name and constructor dependencies.
- `/auto/` without `viewFactory`: yuf finds the view by the file name (`ClassNameViewFactory`). Nothing is registered.

### With ViewMap

For `https://my-project.ddev.site/` (`/index.html` redirects to `/`, so each page has one URL):

1. `public/index.php` creates the application with `App::fromEnvironment()` (it reads `.env.php`), adds the language
   and the routes with `withLanguage()` and `withHtmlRoute()`, and runs it.
2. The route `/` with the view group `frontend` matches. It is public (`requiresLogin: false`). The file name defaults
   to `index.html` (`defaultFileTitle: 'index'`).
3. The `ViewMap` of the route maps the file name `index` to the view `app\view\frontend\IndexView`; yuf creates it with
   the `ViewContext` of the request. Its `execute()` method sets the values for the page.
4. The template `templates/default.html` is rendered, and `<tst:loadSubTpl tplfile="{this}"/>` includes the content
   file `html/index.html`. `{tst:text value='greeting'}` prints a value set by the view. `addText()` escapes plain
   texts, `addHtml()` outputs trusted HTML as it is.

HTML responses are not cached by browsers; a page without personal data can call
`respondNotModifiedIfUnchanged(dataVersion: …)` first in `execute()` to answer `304` before rendering (see
[views.md](../vendor/actra/yuf/docs/views.md)).

### Automatic view detection

For `https://my-project.ddev.site/auto/` (the file name defaults to `welcome.html`, `/auto/welcome.html` redirects to
`/auto/`):

1. The route `/auto/` with the view group `auto` matches. It has no `viewFactory`.
2. yuf builds the class name from the view group and the file title: `app\view\auto\php\welcome`, loaded from
   `app/view/auto/php/welcome.php`, and creates it with `new $className(context: $context)`.
3. If there is no such class (e.g. `/auto/about.html`), the page is rendered from `html/about.html` without view,
   because the route sets `requiresView: false`. If there is no content file either, the response is 404.

By default (`requiresView: true`), a page without view is a 404. Set `requiresView: false` only for routes whose content
files are all public: without view, nothing checks access.

The class name equals the file title, so these view classes are lowerCamelCase (`welcome`, `contactForm`), as the
coding standard requires for yuf view classes ([naming.md](../vendor/actra/coding-standard/standards/naming.md),
section 2). A page without view cannot set values, so the template of `auto` has a fixed title.

## Add a page

**With ViewMap** (route `/`), to add `/about.html`:

1. Create `app/view/frontend/html/about.html` with the content.
2. Create the view class `app/view/frontend/AboutView.php` (a copy of `IndexView`). It must set every value the
   template and content use (e.g. `title`), otherwise rendering fails with a clear error message.
3. Register it in the `ViewMap` of the route in `public/index.php`:
   ```php
   viewFactory: new ViewMap()
       ->add(fileTitle: 'index', create: fn(ViewContext $context): BaseView => new IndexView(context: $context))
       ->add(fileTitle: 'about', create: fn(ViewContext $context): BaseView => new AboutView(context: $context)),
   ```

**Automatic** (route `/auto/`), to add `/auto/contact.html`:

1. Create `app/view/auto/html/contact.html` with the content. This is enough for a static page
   (`requiresView: false`).
2. If the page needs a view, create `app/view/auto/php/contact.php` with the class `app\view\auto\php\contact` (a copy
   of `welcome`). Nothing has to be registered.

**When to use which:** use the `ViewMap` when views need dependencies (repositories, services) or meaningful class
names, which is the case for most pages of an application. Use the automatic detection for many simple or static pages
that need no dependencies.

## Optional features

The example uses none of them; add them when the project needs them (details in
[views.md](../vendor/actra/yuf/docs/views.md)):

- **Login page:** `->withLoginTarget(loginTarget: LoginTarget::local(path: '/login.html'))` in `public/index.php`
  redirects visitors without a login from the pages of a route with `requiresLogin: true` to the login page with
  `?returnTo=…` (other public pages of the route in `publicFileTitles:`); the login page redirects back to
  `LoginRedirect::findReturnPath()` (see [session-and-login.md](../vendor/actra/yuf/docs/session-and-login.md)). A
  login page on another host of the same server is possible with
  `LoginTarget::remote(url:, loginHandOver:, handOverPath:, rateLimiter: $app->getRateLimiter())` (see
  [session-and-login.md](../vendor/actra/yuf/docs/session-and-login.md#login-on-another-host)).
- **Navigation:** `->withNavigation(navigationProvider: …)` in `public/index.php` builds the navigation per request;
  views read it with `$this->context->getNavigation()`.
- **Texts of yuf:** tables and login results have German texts by default. Projects in other languages pass
  `messages: TableMessages::english()` to `SmartTable`, `DbResultTable` and `TableHelper::createDbResultTable()` (see
  [templates.md](../vendor/actra/yuf/docs/templates.md)), and use
  `AuthResultEnum::label(messages: AuthResultMessages::english())`, or own texts in the constructors.
- **Tables:** give every sortable `DbResultTable` a stable secondary order with
  `$table->addSortTieBreaker(column: 'id')`, so rows with equal sort values keep their order across pages
  (see [database.md](../vendor/actra/yuf/docs/database.md)).
