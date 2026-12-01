<?php

namespace Michaeld555\FilamentCroppie\Tests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Michaeld555\FilamentCroppie\Components\SpatieMediaLibraryCroppie;
use Michaeld555\FilamentCroppie\Tests\Fixtures\UploadForm;
use Orchestra\Testbench\TestCase;
use ReflectionClass;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;

require_once __DIR__.'/Fixtures/UploadForm.php';

class SpatieMediaLibraryCroppieTest extends TestCase
{
    protected $enablesPackageDiscoveries = true;

    public function test_crop_is_saved_to_the_models_collection_and_reloaded_on_edit(): void
    {
        config(['app.key' => str_repeat('a', 32)]);
        Storage::fake('public');
        Schema::create('portraits', function (Blueprint $table) {
            $table->id();
        });
        $package = dirname((new ReflectionClass(MediaLibraryServiceProvider::class))->getFileName(), 2);
        (require $package.'/database/migrations/create_media_table.php.stub')->up();

        $record = Portrait::create();
        Livewire::test(MediaForm::class, ['record' => $record])
            ->assertSee('filament-croppie', false)
            ->set('data.avatar', [UploadedFile::fake()->image('portrait.png', 200, 200)])
            ->call('save')
            ->assertHasNoErrors();

        $media = $record->fresh()->getFirstMedia('portraits');
        $this->assertSame('portrait.png', $media->file_name);
        Storage::disk('public')->assertExists($media->getPathRelativeToRoot());

        Livewire::test(MediaForm::class, ['record' => $record])
            ->assertSet('data.avatar', [$media->uuid => $media->uuid])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame($media->uuid, $record->fresh()->getFirstMedia('portraits')->uuid);
    }
}

class Portrait extends Model implements HasMedia
{
    use InteractsWithMedia;

    public $timestamps = false;
}

class MediaForm extends UploadForm
{
    public Portrait $record;

    protected function getFormModel(): Model
    {
        return $this->record;
    }

    protected function getFormSchema(): array
    {
        return [SpatieMediaLibraryCroppie::make('avatar')->collection('portraits')->disk('public')->preserveFilenames()];
    }

    public function save(): void
    {
        $this->form->getState();
    }
}
