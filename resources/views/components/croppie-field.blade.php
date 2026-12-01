@php
    $options = [
        'viewport' => ['width' => (int) $getViewportWidth(), 'height' => (int) $getViewportHeight(), 'type' => $getViewportType()],
        'boundary' => ['width' => (int) $getBoundaryWidth(), 'height' => (int) $getBoundaryHeight()],
        'showZoomer' => $getShowZoomer(),
        'enableExif' => $getEnableOrientation(),
        'enableOrientation' => $getEnableOrientation(),
        'enableResize' => $getEnableResize(),
        'enableZoom' => $getEnableZoom(),
        'enforceBoundary' => $getEnforceBoundary(),
        'mouseWheelZoom' => $getMouseWheelZoom(),
    ];
    $result = ['type' => 'blob', 'size' => $getImageSize(), 'format' => $getImageFormat(), 'circle' => $getForceCircleResult()];
    $label = 'filament-croppie::messages.modal.croppie-image.';
@endphp

<filament-croppie data-heic-decoder="{{ \Filament\Support\Facades\FilamentAsset::getScriptSrc('heic-decoder', package: 'michaeld555/filament-croppie') }}"
    data-options="{{ json_encode($options, JSON_THROW_ON_ERROR) }}"
    data-result="{{ json_encode($result, JSON_THROW_ON_ERROR) }}" data-name="{{ $getImageName() }}"
    data-error="{{ __($label . 'error') }}" @if ($isDisabled()) data-disabled @endif>
    @if (view()->exists('filament-forms::components.file-upload'))
        @include('filament-forms::components.file-upload')
    @else
        {!! $field->toEmbeddedHtml() !!}
    @endif

    <dialog wire:ignore.self data-size="{{ $getModalSize() }}" aria-label="{{ $getModalTitle() }}">
        @if ($icon = $getModalIcon())
            <x-filament::icon :icon="$icon" class="croppie-modal-icon" />
        @endif
        <h2>{{ $getModalTitle() }}</h2>
        <p>{{ $getModalDescription() }}</p>
        <div wire:ignore data-editor class="{{ $getCustomClasses() }}"></div>
        <footer>
            <x-filament::button type="button" data-cancel color="gray">{{ __($label . 'cancel') }}</x-filament::button>
            <x-filament::button type="button" wire:ignore.self data-save>{{ __($label . 'send-image') }}</x-filament::button>
        </footer>
    </dialog>
    <p data-feedback role="alert" wire:ignore></p>
</filament-croppie>
