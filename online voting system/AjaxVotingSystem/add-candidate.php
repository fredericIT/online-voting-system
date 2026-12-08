<?php

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/candidate-photo.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Only GET and POST requests are allowed.');
}

session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

$_SESSION['candidate_csrf_token'] ??= bin2hex(random_bytes(32));
$values = ['full_name' => '', 'department' => '', 'manifesto' => '', 'photograph' => ''];
$errors = [];
$formError = '';
$photoUpload = null;
$successName = $_SESSION['candidate_added'] ?? '';
unset($_SESSION['candidate_added']);

function candidateFormEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $value) {
        if (isset($_POST[$field]) && !is_string($_POST[$field])) {
            $errors[$field] = 'Please enter a valid text value.';
        } else {
            $values[$field] = trim($_POST[$field] ?? '');
        }
    }

    $token = $_POST['csrf_token'] ?? '';
    if (candidatePhotoPostTooLarge()) {
        http_response_code(413);
        $formError = 'The upload is too large. Choose a photo no larger than 2 MB and try again.';
    } elseif (!is_string($token) || !hash_equals($_SESSION['candidate_csrf_token'], $token)) {
        http_response_code(403);
        $formError = 'Your form session has expired. Please try submitting again.';
    } else {
        foreach (['full_name' => 'Full name', 'department' => 'Department', 'manifesto' => 'Manifesto'] as $field => $label) {
            $limit = $field === 'manifesto' ? 5000 : 150;
            if ($values[$field] === '') {
                $errors[$field] = $label . ' is required.';
            } elseif (mb_strlen($values[$field], 'UTF-8') > $limit) {
                $errors[$field] = $label . ' must be ' . $limit . ' characters or fewer.';
            }
        }

        $photoResult = validateCandidatePhotoUpload($_FILES['candidate_photo'] ?? null);
        $photoUpload = $photoResult['upload'];
        if ($photoResult['error'] !== '') {
            $errors['candidate_photo'] = $photoResult['error'];
        }

        if ($photoUpload === null && $values['photograph'] !== '' && (
            mb_strlen($values['photograph'], 'UTF-8') > 255
            || filter_var($values['photograph'], FILTER_VALIDATE_URL) === false
            || !in_array(strtolower((string) parse_url($values['photograph'], PHP_URL_SCHEME)), ['http', 'https'], true)
        )) {
            $errors['photograph'] = 'Enter an http:// or https:// photo URL of 255 characters or fewer.';
        }

        if ($errors) {
            http_response_code(422);
            $formError = 'Please correct the highlighted fields.';
        } else {
            $storedPhoto = null;
            try {
                $pdo = getDatabaseConnection();
                if ($photoUpload !== null) {
                    $storedPhoto = saveCandidatePhotoUpload($photoUpload);
                }
                $statement = $pdo->prepare(
                    'INSERT INTO candidates (full_name, photograph, department, manifesto)
                     VALUES (:full_name, :photograph, :department, :manifesto)'
                );
                $statement->execute([
                    'full_name' => $values['full_name'],
                    'photograph' => $storedPhoto ?? ($values['photograph'] ?: 'assets/images/default-candidate.svg'),
                    'department' => $values['department'],
                    'manifesto' => $values['manifesto'],
                ]);

                $_SESSION['candidate_added'] = $values['full_name'];
                $_SESSION['candidate_csrf_token'] = bin2hex(random_bytes(32));
                header('Location: add-candidate.php', true, 303);
                exit;
            } catch (Throwable $exception) {
                if ($storedPhoto !== null) {
                    unlink(__DIR__ . '/' . $storedPhoto);
                }
                error_log('Candidate creation failed: ' . $exception->getMessage());
                http_response_code(500);
                $formError = 'Unable to add the candidate right now. Your details are still below; please try again.';
            }
        }
    }

    if ($formError !== '' && isset($_FILES['candidate_photo']) && !isset($errors['candidate_photo'])
        && ($_FILES['candidate_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $errors['candidate_photo'] = 'Please choose your photo again before resubmitting.';
    }
}

require __DIR__ . '/includes/header.php';
?>

    <main class="section">
        <section class="container vote-panel candidate-management" aria-labelledby="add-candidate-heading">
            <div class="section-header">
                <h2 id="add-candidate-heading">Add Candidate</h2>
                <p>Enter the candidate's details to include them in the university election.</p>
            </div>

            <?php if ($successName !== ''): ?>
                <div class="status-message success candidate-notice" role="status">
                    <?= candidateFormEscape($successName) ?> has been added successfully.
                    <a href="index.php#candidates">View candidates</a>
                </div>
            <?php endif; ?>

            <?php if ($formError !== ''): ?>
                <div class="status-message error candidate-notice" role="alert"><?= candidateFormEscape($formError) ?></div>
            <?php endif; ?>

            <form action="add-candidate.php" method="post" enctype="multipart/form-data" class="candidate-form">
                <input type="hidden" name="csrf_token" value="<?= candidateFormEscape($_SESSION['candidate_csrf_token']) ?>">

                <div class="form-grid">
                    <div class="field">
                        <label for="candidate-name">Full name</label>
                        <input id="candidate-name" name="full_name" type="text" maxlength="150" required autocomplete="name" placeholder="Example: Uwase Keza" value="<?= candidateFormEscape($values['full_name']) ?>"<?= isset($errors['full_name']) ? ' aria-invalid="true" aria-describedby="name-error"' : '' ?>>
                        <?php if (isset($errors['full_name'])): ?>
                            <span class="field-error" id="name-error"><?= candidateFormEscape($errors['full_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="candidate-department">Department</label>
                        <input id="candidate-department" name="department" type="text" maxlength="150" required value="<?= candidateFormEscape($values['department']) ?>"<?= isset($errors['department']) ? ' aria-invalid="true" aria-describedby="department-error"' : '' ?>>
                        <?php if (isset($errors['department'])): ?>
                            <span class="field-error" id="department-error"><?= candidateFormEscape($errors['department']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="field">
                    <label for="candidate-manifesto">Manifesto</label>
                    <textarea id="candidate-manifesto" name="manifesto" rows="5" maxlength="5000" required aria-describedby="manifesto-help<?= isset($errors['manifesto']) ? ' manifesto-error' : '' ?>"<?= isset($errors['manifesto']) ? ' aria-invalid="true"' : '' ?>><?= candidateFormEscape($values['manifesto']) ?></textarea>
                    <span class="field-help" id="manifesto-help">Describe the candidate's goals and plans, up to 5,000 characters.</span>
                    <?php if (isset($errors['manifesto'])): ?>
                        <span class="field-error" id="manifesto-error"><?= candidateFormEscape($errors['manifesto']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="candidate-photo">Upload candidate photo (optional)</label>
                    <input id="candidate-photo" name="candidate_photo" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-upload-help photo-selection-error<?= isset($errors['candidate_photo']) ? ' photo-upload-error' : '' ?>"<?= isset($errors['candidate_photo']) ? ' aria-invalid="true"' : '' ?>>
                    <span class="field-help" id="photo-upload-help">JPG, PNG, or WebP, up to 2 MB and 12 megapixels. An uploaded photo takes priority over a photo URL.</span>
                    <span class="field-error" id="photo-selection-error" role="alert"></span>
                    <?php if (isset($errors['candidate_photo'])): ?>
                        <span class="field-error" id="photo-upload-error"><?= candidateFormEscape($errors['candidate_photo']) ?></span>
                    <?php endif; ?>
                    <div class="candidate-photo-preview" id="photo-preview" hidden>
                        <img id="candidate-photo-preview" alt="Selected candidate photo preview">
                    </div>
                </div>

                <div class="field">
                    <label for="candidate-photo-url">Photo URL (optional alternative)</label>
                    <input id="candidate-photo-url" name="photograph" type="url" maxlength="255" placeholder="https://example.com/photo.jpg" value="<?= candidateFormEscape($values['photograph']) ?>" aria-describedby="photo-help<?= isset($errors['photograph']) ? ' photo-error' : '' ?>"<?= isset($errors['photograph']) ? ' aria-invalid="true"' : '' ?>>
                    <span class="field-help" id="photo-help">If you do not upload a file, you can use a public image link. Leave both blank to use the default portrait.</span>
                    <?php if (isset($errors['photograph'])): ?>
                        <span class="field-error" id="photo-error"><?= candidateFormEscape($errors['photograph']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-btn">Add Candidate</button>
                    <a class="secondary-btn" href="index.php#candidates">Back to Candidates</a>
                </div>
            </form>
        </section>
    </main>

    <script src="assets/js/candidate-form.js" defer></script>

<?php
$includeVotingScripts = false;
require __DIR__ . '/includes/footer.php';
