<?php
// Images uploaded in the admin.

const IMAGE_MAX_BYTES = 5 * 1024 * 1024;
const IMAGE_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];

/** Checks and stores the uploaded image in images/$folder. Returns its web path, or sets $error. */
function store_image(array $file, string $folder, string $name, string &$error): string
{
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > IMAGE_MAX_BYTES) {
        $error = 'The image is too large. The maximum is 5 MB, or less if the server is set lower.';
        return '';
    }
    $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
    if (!$info || !isset(IMAGE_TYPES[$info[2]])) {
        $error = 'The image could not be used. Choose a JPG, PNG, GIF or WebP file.';
        return '';
    }
    // The name and extension are ours, never the visitor's, so no script can be uploaded
    $name = strtolower($name) . '-' . bin2hex(random_bytes(4)) . '.' . IMAGE_TYPES[$info[2]];
    $path = __DIR__ . "/../images/$folder";
    if ((!is_dir($path) && !@mkdir($path, 0755)) || !@move_uploaded_file($file['tmp_name'], "$path/$name")) {
        $error = "The image could not be saved. The web server needs write access to the images/$folder folder.";
        return '';
    }
    return "/images/$folder/$name";
}
