<?php

namespace Michaeld555\FilamentCroppie\Tests;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Michaeld555\FilamentCroppie\FilamentCroppieServiceProvider;
use Michaeld555\FilamentCroppie\Tests\Fixtures\UploadForm;
use Orchestra\Testbench\TestCase;

require_once __DIR__.'/Fixtures/UploadForm.php';

class CroppieTest extends TestCase
{
    protected $enablesPackageDiscoveries = true;

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', str_repeat('a', 32));
    }

    protected function getPackageProviders($app): array
    {
        return [FilamentCroppieServiceProvider::class];
    }

    public function test_field_renders_and_stores_a_single_image_through_filament(): void
    {
        Storage::fake('public');
        config(['filament-croppie.modal-croppie.title' => 'Crop profile photo']);

        Livewire::test(UploadForm::class)
            ->assertSee('Crop profile photo')
            ->assertSee('fileUploadFormComponent', false)
            ->set('data.avatar', [UploadedFile::fake()->image('avatar.png', 200, 200)])
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('saved', 'avatars/avatar.png');

        Storage::disk('public')->assertExists('avatars/avatar.png');
    }

    public function test_existing_path_survives_editing_without_a_new_upload(): void
    {
        Storage::fake('public')->put('avatars/existing.png', UploadedFile::fake()->image('existing.png')->getContent());

        Livewire::test(UploadForm::class, ['avatar' => 'avatars/existing.png'])
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('saved', 'avatars/existing.png');
    }

    public function test_invalid_upload_is_rejected_before_storage(): void
    {
        Storage::fake('public');

        Livewire::test(UploadForm::class)
            ->set('data.avatar', [UploadedFile::fake()->create('notes.txt', 1, 'text/plain')])
            ->call('save')
            ->assertHasErrors();

        $this->assertSame([], Storage::disk('public')->allFiles('avatars'));
    }
}
