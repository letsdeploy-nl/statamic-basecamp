<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Illuminate\Support\Facades\View;
use Letsdeploy\StatamicBasecamp\ServiceProvider;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Fieldset;
use Statamic\Facades\YAML;

class AddonTest extends TestCase
{
    public function test_views_resolve_by_plain_path(): void
    {
        $this->assertTrue(View::exists('layout'));
        $this->assertTrue(View::exists('default'));
        $this->assertTrue(View::exists('errors.404'));
        $this->assertTrue(View::exists('sections.hero._hero'));
    }

    public function test_a_site_view_at_the_same_path_wins(): void
    {
        $site = realpath(sys_get_temp_dir()).'/basecamp-views-'.uniqid();
        mkdir($site.'/sections/hero', recursive: true);
        file_put_contents($site.'/sections/hero/_hero.antlers.html', 'site hero');

        View::getFinder()->prependLocation($site);
        View::getFinder()->flush();

        $this->assertStringStartsWith($site, View::getFinder()->find('sections.hero._hero'));
        $this->assertStringContainsString('resources/views/sections/faq', View::getFinder()->find('sections.faq._faq'));
    }

    public function test_every_fieldset_import_resolves(): void
    {
        $fieldsets = glob(__DIR__.'/../resources/fieldsets/{*,*/*}.yaml', GLOB_BRACE);
        $this->assertNotEmpty($fieldsets);

        foreach ($fieldsets as $file) {
            $handle = str_replace(['/', '.yaml'], ['.', ''], substr($file, strlen(__DIR__.'/../resources/fieldsets/')));
            $fieldset = Fieldset::find('basecamp::'.$handle);

            $this->assertNotNull($fieldset, $handle);
            $fieldset->fields()->all();
        }
    }

    public function test_the_page_builder_lists_every_section(): void
    {
        $sets = Fieldset::find('basecamp::page_builder')->fields()->get('page_builder')->fieldtype()->flattenedSetsConfig();

        $sections = array_map('basename', glob(__DIR__.'/../resources/views/sections/*', GLOB_ONLYDIR));

        $this->assertEqualsCanonicalizing($sections, $sets->keys()->all());
    }

    public function test_the_published_collection_blueprints_import_the_page_builder(): void
    {
        foreach (glob(__DIR__.'/../stubs/site/resources/blueprints/collections/*/*.yaml') as $file) {
            $blueprint = Blueprint::make()->setContents(YAML::file($file)->parse());

            $this->assertTrue($blueprint->hasField('page_builder'), $file);
        }
    }

    public function test_the_site_files_are_publishable(): void
    {
        $this->assertSame(
            [realpath(__DIR__.'/../stubs/site') => base_path()],
            array_combine(
                array_map('realpath', array_keys(ServiceProvider::pathsToPublish(ServiceProvider::class, 'basecamp-site'))),
                ServiceProvider::pathsToPublish(ServiceProvider::class, 'basecamp-site')
            )
        );
    }

    public function test_the_blog_files_are_publishable_and_use_the_article_block(): void
    {
        $paths = ServiceProvider::pathsToPublish(ServiceProvider::class, 'basecamp-articles');

        $this->assertSame([realpath(__DIR__.'/../stubs/articles')], array_map('realpath', array_keys($paths)));

        $blueprint = Blueprint::make()->setContents(
            YAML::file(__DIR__.'/../stubs/articles/resources/blueprints/collections/articles/article.yaml')->parse()
        );

        $this->assertTrue($blueprint->hasField('content'));
        $this->assertTrue($blueprint->hasField('author'));
        $this->assertTrue($blueprint->hasField('excerpt'));
        $this->assertTrue(View::exists('articles.show'));
    }

    public function test_globals_and_navigation_blueprints_fall_back_to_the_addon(): void
    {
        foreach (glob(__DIR__.'/../resources/blueprints/{globals,navigation}/*.yaml', GLOB_BRACE) as $file) {
            $handle = basename(dirname($file)).'.'.basename($file, '.yaml');
            $blueprint = Blueprint::find($handle);

            $this->assertNotNull($blueprint, $handle);
            $blueprint->fields()->all();
        }
    }

    public function test_dutch_translations_load(): void
    {
        app()->setLocale('nl');

        $this->assertSame('Verder lezen', __('Continue reading'));
    }
}
