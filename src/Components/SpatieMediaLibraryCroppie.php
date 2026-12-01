<?php

namespace Michaeld555\FilamentCroppie\Components;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Michaeld555\FilamentCroppie\Components\Concerns\HasCroppieEditor;

class SpatieMediaLibraryCroppie extends SpatieMediaLibraryFileUpload
{
    use HasCroppieEditor;
}
