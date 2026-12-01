<?php

namespace Michaeld555\FilamentCroppie\Components;

use Filament\Forms\Components\FileUpload;
use Michaeld555\FilamentCroppie\Components\Concerns\HasCroppieEditor;

class Croppie extends FileUpload
{
    use HasCroppieEditor;
}
