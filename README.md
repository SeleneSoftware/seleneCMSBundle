# SeleneCMS Bundle
This is a bundle for the [Symfony](https://www.symfony.com) Web Framework.  As such, installing requires a few needed steps.  First, have an updated version of the [Composer Package Manager](https://www.getcomposer.org/installation) installed on your system.

## Requirements
- **PHP**: 8.1 or later.  The Symfony versions below set the real floor: Symfony 7.4 requires PHP 8.2 or later, and Symfony 8.0 - 8.2 require PHP 8.4 or later.
- **Symfony**: 7.4, 8.0, 8.1 and 8.2.
- **Twig**: 3.27 or later.
- **Doctrine**: ORM 3.2 or later, with DoctrineBundle 2.12 or later (DoctrineBundle 3.1 or later is required on Symfony 8).
- **EasyAdmin**: 4.9 or later, within 4.x.

The authoritative list is the `require` section of `composer.json`.

The rich text editor comes from `emileperron/tinymce-bundle`, which ships TinyMCE 7. TinyMCE 7 is licensed GPL-2.0-or-later, or commercially from Tiny; the bundle selects the GPL option unless you provide a license key.

If your application used `eckinox/tinymce-bundle`, change `Eckinox\TinymceBundle` to `EmilePerron\TinymceBundle` in your `use` statements and `config/bundles.php`. The `tinymce` configuration and Twig functions keep the same names.

## Installation
This bundle enables CMS functionality on a Symfony site.  This requires a few instalation steps, hopefully the Symfony Flex took care of them, but here are the steps.

If you are using Symfony Flex, as you should be, just run this composer command in your project:
```bash composer require selenesoftware/cms-bundle```
The Recipe will install the necessary Controllers and configurations so that you can just get started.

If you aren't using Flex, you will need to add the following line:
```php
// app/AppKernel.php
class AppKernel extends Kernel
{
    public function registerBundles()
    {
        $bundles = [
            // ...
            new Selene\CMSBundle\seleneCMSBundle(),

        ];

        // ...

    }

}
```
### Generate the boilerplate

Once the bundle is registered, run this in your application to create the controllers, templates and configuration it needs:

```bash
php bin/console selene:generate:boilerplate
```

| Created | Files |
|---|---|
| Controllers | `src/Controller/`: `BlogController`, `SecurityController`, `RegistrationController`, `ProfileController`, `Admin/DashboardController` |
| Templates | `templates/`: `base.html.twig`, `blog/index.html.twig`, `blog/post.html.twig`, `security/login.html.twig`, `registration/register.html.twig`, `confirmation_email.html.twig`, `profile/index.html.twig`, `admin/dashboard.html.twig` |
| Configuration | `config/packages/selene_cms.yaml` (Doctrine mapping) and, only if you have no security configuration, `config/packages/security.yaml` |

Existing files are never overwritten, so it is safe to run again. If you already have a security configuration, the command prints the settings for you to merge into it. **Keep the `^/admin` access control rule**: the attribute on the generated dashboard does not protect the other admin pages.

Options:

- `--dry-run` lists what would be created without writing anything.
- `--namespace=Acme` sets your application's root namespace (default `App`).

The generated controllers get their routes through your application's normal attribute route loading. Password reset pages are not generated yet.

Once that is done, set up your database. The bundle does not ship migrations, so generate them in your application:

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

This will install the following routes in your application:
/blog
/blog/{slug}
/register
/login
/logout
/profile
/admin

## Usage

Content is managed in the backend when a Twig extension is used.  The name of the block will appear in the admin panel on first load and give the ability to change the data inside the tag.  To create a content block with the title "selene", use the following tag.

Images also have a content block.  If an image has been uploaded in the sytem, a slug is generated that will load the url of that image.  If the image hasn't been uploaded yet, the url given will be used as a default.
```Twig
{% apply selene_content %}<div class="block">This is the default content in the block</div>{% endapply%}

<img srg="{% apply name_image %}image/url.jpg"{% endapply %}
```

This also installs settings, which are true/false or on/off.  To use one of those, use the following tag:
```Twig
{% if getSetting('Search') %}<div class="search"><input type="text"></div>{% endif %}
```

Settings by default are false, so the first time that is loaded on the site, the stuff in between will not show.

The wonderful thing about content and setting tags is the default setting.  You don't have to create them in the admin panel to create one.  Just program it in your Twig template and it will appear on your admin panel the first time it is rendered.  From there, you can change them however you want.  And if you need to use the same content in different places, you can do just that.

## Plugins
A plugin is a service that implements `Selene\CMSBundle\Interfaces\PluginInterface`. It can live in your application or in a separate bundle.

```php
namespace App\Plugin;

use Selene\CMSBundle\Interfaces\PluginInterface;

class GalleryPlugin implements PluginInterface
{
    public function getName(): string
    {
        return 'acme_gallery';
    }

    public function getLabel(): string
    {
        return 'Gallery';
    }
}
```

With `autoconfigure` enabled, the service is registered automatically. Otherwise, tag it with `selene_cms.plugin`.

Inject `Selene\CMSBundle\Plugin\PluginRegistry` to look plugins up with `all()`, `has($name)` and `get($name)`. Plugin names must be unique.

## Blog Tags and SEO Meta Tags

Each blog article has an optional list of tags, edited in the **Tags** field of the blog form in the admin panel. Tags are trimmed, split on commas, and de-duplicated without regard to case. In PHP and Twig they are available through `getTags()` / `blog.tags`.

To put them in the HTML header, call the `getBlogMetaTags()` Twig function inside the `<head>` of your article page. For example, if your base layout has a `meta` block there:

```Twig
{# templates/base.html.twig #}
<head>
    {% block meta %}{% endblock %}
</head>

{# templates/blog/post.html.twig #}
{% block meta %}
    {{ getBlogMetaTags(blog) }}
{% endblock %}
```

An article tagged `Symfony` and `CMS` produces:

```html
<meta name="keywords" content="Symfony, CMS">
<meta property="article:tag" content="Symfony">
<meta property="article:tag" content="CMS">
```

Tag values are HTML-escaped, and nothing is output for an article without tags.

Note that Google does not use the `keywords` meta tag for ranking, although other tools may read it. `article:tag` is the Open Graph property for article tags.

### Database Migration

Tags are stored in a new, nullable `tags` column on the blog table. The bundle does not ship migrations; your application owns them. After updating the bundle, generate a migration, review its SQL, and run it:

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

## Contributing
Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License
[MIT](https://choosealicense.com/licenses/mit/)
