<?php

namespace Michaeld555\FilamentCroppie;

use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentCroppieServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-croppie';

    public static string $viewNamespace = 'filament-croppie';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasConfigFile()
            ->hasTranslations()
            ->hasViews();

        $package->hasInstallCommand(function (InstallCommand $command) {
            $command
                ->startWith(function (InstallCommand $command) {
                    if ($command->confirm('Would you like to publish the config file?', false)) {
                        $command->callSilent('vendor:publish', ['--tag' => 'filament-croppie-config', '--force' => true]);
                    }

                    if ($command->confirm('Would you like to publish the translations?', false)) {
                        $command->callSilent('vendor:publish', ['--tag' => 'filament-croppie-translations', '--force' => true]);
                    }
                })
                ->endWith(function (InstallCommand $command) {
                    $command->call('filament:assets');
                });
        });
    }

    public function packageBooted(): void
    {
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        return [
            Js::make('heic-decoder', __DIR__.'/../resources/dist/heic-decoder.js')->loadedOnRequest(),
            Css::make('filament-croppie', __DIR__.'/../resources/dist/filament-croppie.css'),
            Js::make('filament-croppie', __DIR__.'/../resources/dist/filament-croppie.js'),
        ];
    }

    protected function getAssetPackageName(): string
    {
        return 'michaeld555/filament-croppie';
    }
}
