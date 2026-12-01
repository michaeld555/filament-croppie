# Changelog

All notable changes to `filament-croppie` will be documented in this file.

## Unreleased

- Decode HEIC and HEIF photos in the browser, including files with an empty browser MIME type.
- Support Spatie Media Library collections through the optional `SpatieMediaLibraryCroppie` field.
- Keep the parent Filament modal open when the crop dialog is dismissed with Escape.

- Support Filament Forms 3.2+, 4.x and 5.x using each version’s native upload field.
- Bundle Croppie and its orientation decoder locally. The cropped file now uses Filament’s upload validation, disk, directory and filename settings.
- Apply published modal settings and preserve the existing image when a replacement crop is canceled.

## 1.0.1 - 2025-01-21

- Removed `http-client` dependency.
- Fixed a bug where the directory was not functioning as expected.

## 1.0.0 - 2024-11-13

- Initial release.

