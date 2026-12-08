<?php

const CANDIDATE_PHOTO_MAX_BYTES = 2 * 1024 * 1024;

function candidatePhotoPostTooLarge(): bool
{
    $limit = trim(ini_get('post_max_size'));
    $unit = strtolower(substr($limit, -1));
    $multipliers = ['k' => 1024, 'm' => 1024 ** 2, 'g' => 1024 ** 3];
    $bytes = (float) $limit * ($multipliers[$unit] ?? 1);

    return $bytes > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $bytes;
}

// Inspect the uploaded content rather than trusting the supplied filename or type.
function validateCandidatePhotoUpload(mixed $file): array
{
    if ($file === null) {
        return ['upload' => null, 'error' => ''];
    }

    if (!is_array($file) || !isset($file['error']) || !is_int($file['error'])) {
        return ['upload' => null, 'error' => 'Please choose a valid photo file.'];
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['upload' => null, 'error' => ''];
    }

    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return ['upload' => null, 'error' => 'Choose a photo no larger than 2 MB.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK
        || !isset($file['tmp_name']) || !is_string($file['tmp_name'])
        || !is_uploaded_file($file['tmp_name'])) {
        return ['upload' => null, 'error' => 'The photo could not be uploaded. Please choose it again.'];
    }

    $size = filesize($file['tmp_name']);
    if ($size === false || $size < 1 || $size > CANDIDATE_PHOTO_MAX_BYTES) {
        return ['upload' => null, 'error' => 'Choose a nonempty photo no larger than 2 MB.'];
    }

    $formats = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $dimensions = @getimagesize($file['tmp_name']);
    if (!isset($formats[$mime]) || $dimensions === false || $dimensions['mime'] !== $mime) {
        return ['upload' => null, 'error' => 'Choose a valid JPG, PNG, or WebP image.'];
    }

    [$width, $height] = $dimensions;
    if ($width < 1 || $height < 1 || $width > 6000 || $height > 6000 || $width * $height > 12000000) {
        return ['upload' => null, 'error' => 'Choose a photo up to 12 megapixels, with each side no larger than 6,000 pixels.'];
    }

    $image = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
        'image/png' => @imagecreatefrompng($file['tmp_name']),
        'image/webp' => @imagecreatefromwebp($file['tmp_name']),
    };
    if ($image === false) {
        return ['upload' => null, 'error' => 'Choose a valid JPG, PNG, or WebP image.'];
    }

    return [
        'upload' => [
            'image' => $image,
            'mime' => $mime,
            'extension' => $formats[$mime],
            'width' => $width,
            'height' => $height,
        ],
        'error' => '',
    ];
}

function saveCandidatePhotoUpload(array $upload): string
{
    $image = $upload['image'];
    $relativePath = 'assets/images/candidates/' . bin2hex(random_bytes(16)) . '.' . $upload['extension'];
    $path = dirname(__DIR__) . '/' . $relativePath;
    $directory = dirname($path);
    $output = null;
    $created = false;
    $saved = false;

    try {
        if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Candidate photo directory could not be created.');
        }

        // Keep portraits quick to load and re-encode to remove embedded metadata/payloads.
        $scale = min(1, 1200 / max($upload['width'], $upload['height']));
        if ($scale < 1) {
            $resized = imagescale($image, max(1, (int) round($upload['width'] * $scale)), max(1, (int) round($upload['height'] * $scale)));
            if ($resized === false) {
                throw new RuntimeException('Candidate photo could not be resized.');
            }
            imagedestroy($image);
            $image = $resized;
        }
        imagesavealpha($image, true);

        $output = @fopen($path, 'xb');
        if ($output === false) {
            throw new RuntimeException('Candidate photo file could not be created.');
        }
        $created = true;

        $saved = match ($upload['mime']) {
            'image/jpeg' => @imagejpeg($image, $output, 85),
            'image/png' => @imagepng($image, $output, 6),
            'image/webp' => @imagewebp($image, $output, 85),
        };
        if (!$saved || !fflush($output) || filesize($path) === 0) {
            $saved = false;
            throw new RuntimeException('Candidate photo could not be saved.');
        }

        return $relativePath;
    } finally {
        if (is_resource($output)) {
            fclose($output);
        }
        imagedestroy($image);
        if ($created && !$saved && is_file($path)) {
            unlink($path);
        }
    }
}
