<?php

namespace Michaeld555\FilamentCroppie\Components\Concerns;

use Closure;

trait HasCroppieEditor
{
    protected string|Closure|null $modalTitle = 'Manage Image';

    protected string|Closure|null $modalDescription = 'Crop the image to the correct proportion';

    protected string|Closure|null $modalIcon = 'heroicon-o-photo';

    protected string|Closure|null $modalSize = '4xl';

    protected string|Closure|null $customClasses = '';

    protected bool|Closure|null $enableOrientation = false;

    protected bool|Closure|null $enableResize = false;

    protected bool|Closure|null $enableZoom = true;

    protected bool|Closure|null $enforceBoundary = true;

    protected bool|Closure|string $mouseWheelZoom = true;

    protected bool|Closure|null $showZoomer = true;

    protected bool|Closure|null $forceCircleResult = false;

    protected string|Closure|null $viewportType = 'circle';

    protected string|Closure|null $viewportHeight = '200';

    protected string|Closure|null $viewportWidth = '200';

    protected string|Closure|null $boundaryHeight = '400';

    protected string|Closure|null $boundaryWidth = '600';

    protected string|Closure|null $imageFormat = 'png';

    protected string|Closure|null $imageSize = 'viewport';

    protected string|Closure|null $imageName = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->view('filament-croppie::components.croppie-field');
        $this->image();

        $this->maxFiles(1);

        $this->multiple(false);

        $this->visibility('public');

        $this->acceptedFileTypes([
            'image/png', 'image/jpeg', 'image/webp', 'image/gif', 'image/bmp', 'image/avif',
            'image/apng', 'image/heic', 'image/heif', 'image/tiff', 'image/x-icon',
            'image/vnd.microsoft.icon', 'image/jp2', 'image/jxr',
        ]);

        $modal = array_replace(
            config('filament-croppie.modal-croppie', []),
            config('filament-croppie.modal.croppie-image', []),
        );

        $this->modalTitle($modal['title'] ?? 'Manage Image');
        $this->modalDescription($modal['description'] ?? 'Crop the image to the correct proportion');
        $this->modalIcon($modal['icon'] ?? null);
        $this->modalSize($modal['size'] ?? '4xl');
        $this->boundaryHeight($modal['boundary-height'] ?? '400');
        $this->boundaryWidth($modal['boundary-width'] ?? '600');
        $this->viewportHeight($modal['viewport-height'] ?? '200');
        $this->viewportWidth($modal['viewport-width'] ?? '200');
        $this->enableResize($modal['enable-resize'] ?? false);
        $this->enableZoom($modal['enable-zoom'] ?? true);
        $this->showZoomer($modal['show-zoomer'] ?? true);
        $this->viewportType($modal['viewport-type'] ?? 'circle');

    }

    public function modalTitle(string|Closure|null $modalTitle): static
    {
        $this->modalTitle = $modalTitle;

        return $this;
    }

    public function getModalTitle(): ?string
    {
        return $this->evaluate($this->modalTitle);
    }

    public function modalDescription(string|Closure|null $modalDescription): static
    {
        $this->modalDescription = $modalDescription;

        return $this;
    }

    public function getModalDescription(): ?string
    {
        return $this->evaluate($this->modalDescription);
    }

    public function modalIcon(string|Closure|null $modalIcon): static
    {
        $this->modalIcon = $modalIcon;

        return $this;
    }

    public function getModalIcon(): ?string
    {
        return $this->evaluate($this->modalIcon);
    }

    public function modalSize(string|Closure|null $modalSize): static
    {
        $this->modalSize = $modalSize;

        return $this;
    }

    public function getModalSize(): ?string
    {
        return $this->evaluate($this->modalSize);
    }

    public function customClasses(string|Closure|null $customClasses): static
    {
        $this->customClasses = $customClasses;

        return $this;
    }

    public function getCustomClasses(): ?string
    {
        return $this->evaluate($this->customClasses);
    }

    public function enableOrientation(bool|Closure|null $enableOrientation): static
    {
        $this->enableOrientation = $enableOrientation;

        return $this;
    }

    public function getEnableOrientation(): ?bool
    {
        return $this->evaluate($this->enableOrientation);
    }

    public function enableResize(bool|Closure|null $enableResize): static
    {
        $this->enableResize = $enableResize;

        return $this;
    }

    public function getEnableResize(): ?bool
    {
        return $this->evaluate($this->enableResize);
    }

    public function enableZoom(bool|Closure|null $enableZoom): static
    {
        $this->enableZoom = $enableZoom;

        return $this;
    }

    public function getEnableZoom(): ?bool
    {
        return $this->evaluate($this->enableZoom);
    }

    public function enforceBoundary(bool|Closure|null $enforceBoundary): static
    {
        $this->enforceBoundary = $enforceBoundary;

        return $this;
    }

    public function getEnforceBoundary(): ?bool
    {
        return $this->evaluate($this->enforceBoundary);
    }

    public function mouseWheelZoom(bool|Closure|string $mouseWheelZoom): static
    {
        $this->mouseWheelZoom = $mouseWheelZoom;

        return $this;
    }

    public function getMouseWheelZoom(): bool|string
    {
        return $this->evaluate($this->mouseWheelZoom);
    }

    public function showZoomer(bool|Closure|null $showZoomer): static
    {
        $this->showZoomer = $showZoomer;

        return $this;
    }

    public function getShowZoomer(): ?bool
    {
        return $this->evaluate($this->showZoomer);
    }

    public function forceCircleResult(bool|Closure|null $forceCircleResult): static
    {
        $this->forceCircleResult = $forceCircleResult;

        return $this;
    }

    public function getForceCircleResult(): ?bool
    {
        return $this->evaluate($this->forceCircleResult);
    }

    public function viewportType(string|Closure|null $viewportType): static
    {
        $this->viewportType = $viewportType;

        return $this;
    }

    public function getViewportType(): ?string
    {
        return $this->evaluate($this->viewportType);
    }

    public function viewportHeight(string|Closure|null $viewportHeight): static
    {
        $this->viewportHeight = $viewportHeight;

        return $this;
    }

    public function getViewportHeight(): ?string
    {
        return $this->evaluate($this->viewportHeight);
    }

    public function viewportWidth(string|Closure|null $viewportWidth): static
    {
        $this->viewportWidth = $viewportWidth;

        return $this;
    }

    public function getViewportWidth(): ?string
    {
        return $this->evaluate($this->viewportWidth);
    }

    public function boundaryHeight(string|Closure|null $boundaryHeight): static
    {
        $this->boundaryHeight = $boundaryHeight;

        return $this;
    }

    public function getBoundaryHeight(): ?string
    {
        return $this->evaluate($this->boundaryHeight);
    }

    public function boundaryWidth(string|Closure|null $boundaryWidth): static
    {
        $this->boundaryWidth = $boundaryWidth;

        return $this;
    }

    public function getBoundaryWidth(): ?string
    {
        return $this->evaluate($this->boundaryWidth);
    }

    public function imageFormat(string|Closure|null $imageFormat): static
    {
        $this->imageFormat = $imageFormat;

        return $this;
    }

    public function getImageFormat(): ?string
    {
        return $this->evaluate($this->imageFormat);
    }

    public function imageSize(string|Closure|null $imageSize): static
    {
        $this->imageSize = $imageSize;

        return $this;
    }

    public function getImageSize(): ?string
    {
        return $this->evaluate($this->imageSize);
    }

    public function imageName(string|Closure|null $imageName): static
    {
        $this->imageName = $imageName;

        return $this;
    }

    public function getImageName(): ?string
    {
        return $this->evaluate($this->imageName);
    }

    public function imageEditor(bool|Closure $condition = true): static
    {
        $this->hasImageEditor = false;

        return $this;
    }

    public function multiple(bool|Closure $condition = false): static
    {
        $this->isMultiple = false;

        return $this;
    }

    public function maxFiles(int|Closure|null $count): static
    {
        $this->maxFiles = 1;

        return $this;
    }
}
