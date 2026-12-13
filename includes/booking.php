<?php
declare(strict_types=1);

function privateBookingDirectory(string $configured): ?string
{
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $path = $configured !== '' ? realpath($configured) : false;
    if (!$root || !$path || !is_dir($path) || !is_writable($path)) {
        return null;
    }

    $normalise = static function (string $value): string {
        $value = rtrim(str_replace('\\', '/', $value), '/') . '/';
        return PHP_OS_FAMILY === 'Windows' ? strtolower($value) : $value;
    };
    $webRoot = $normalise($root);
    $storage = $normalise($path);
    return str_starts_with($storage, $webRoot) || str_starts_with($webRoot, $storage) ? null : $path;
}

function saveConsultation(string $directory, array $details): string
{
    $reference = 'JP-' . strtoupper(bin2hex(random_bytes(8)));
    $details = ['reference' => $reference, 'received_at' => date(DATE_ATOM)] + $details;
    $data = json_encode($details, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
    $temporary = tempnam($directory, '.booking-');
    if ($temporary === false) {
        throw new RuntimeException('Booking storage is unavailable.');
    }

    try {
        if (realpath(dirname($temporary)) !== $directory || file_put_contents($temporary, $data) !== strlen($data)) {
            throw new RuntimeException('Booking could not be written.');
        }
        if (!rename($temporary, $directory . DIRECTORY_SEPARATOR . $reference . '.json')) {
            throw new RuntimeException('Booking could not be saved.');
        }
    } finally {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }

    return $reference;
}

function field(array $source, string $name): string
{
    return is_string($source[$name] ?? null) ? trim($source[$name]) : '';
}

defined('JEEVAN_SITE') || exit;
$directory = privateBookingDirectory($site['booking_directory']);
$bookingAvailable = $directory !== null;
$today = date('Y-m-d');
$form = ['centre' => '', 'treatment' => 'initial', 'name' => '', 'mobile' => '', 'date' => ''];
$errors = [];
$consented = false;
$success = null;
$token = '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($bookingAvailable) {
    session_name('JEEVAN_BOOKING');
    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    header('Cache-Control: private, no-store');
    $_SESSION['booking_token'] ??= bin2hex(random_bytes(32));
    $token = $_SESSION['booking_token'];

    if ($method === 'GET' && field($_GET, 'booking') === 'received') {
        $success = $_SESSION['booking_success'] ?? null;
        unset($_SESSION['booking_success']);
    }
}

if ($method === 'POST') {
    if (!$bookingAvailable || !hash_equals($token, field($_POST, 'token'))) {
        http_response_code($bookingAvailable ? 400 : 503);
        $errors['general'] = 'The form is unavailable. Please reload the page or call reception.';
    } else {
        foreach (array_keys($form) as $key) {
            $form[$key] = field($_POST, $key);
        }
        $consented = field($_POST, 'consent') === 'yes';
        $mobile = preg_replace('/[\s().-]+/', '', $form['mobile']);
        if (!isset($bookableCentres[$form['centre']])) {
            $errors['centre'] = 'Choose an available centre.';
        }
        if ($form['treatment'] !== 'initial' && !isset($site['treatments'][$form['treatment']])) {
            $errors['treatment'] = 'Choose a treatment from the list.';
        }
        if (!preg_match("/^[\\p{L}\\p{M}][\\p{L}\\p{M} .’'-]{1,79}$/u", $form['name'])) {
            $errors['name'] = 'Enter your name using 2 to 80 characters.';
        }
        if (!preg_match('/^(?:\+?91|0)?([6-9][0-9]{9})$/D', $mobile ?? '', $match)) {
            $errors['mobile'] = 'Enter a valid 10-digit Indian mobile number.';
        }
        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $form['date'])
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $form['date'])
            : false;
        if (!$date || $date->format('Y-m-d') !== $form['date'] || $form['date'] < $today) {
            $errors['date'] = 'Choose today or a future date.';
        }
        if (!$consented) {
            $errors['consent'] = 'Please confirm we can contact you about this request.';
        }
        if (field($_POST, 'website') !== '' || time() - (int) ($_SESSION['last_booking_at'] ?? 0) < 20) {
            $errors['general'] = 'Please wait a moment before sending another request.';
        }

        if (!$errors) {
            try {
                $reference = saveConsultation($directory, [
                    'centre' => $form['centre'],
                    'treatment' => $form['treatment'],
                    'name' => $form['name'],
                    'mobile' => '+91' . $match[1],
                    'preferred_date' => $form['date'],
                    'contact_consent' => true,
                ]);
                $_SESSION['booking_success'] = $reference;
                $_SESSION['booking_token'] = bin2hex(random_bytes(32));
                $_SESSION['last_booking_at'] = time();
                session_write_close();
                header('Location: booking.php?booking=received#booking', true, 303);
                exit;
            } catch (Throwable) {
                error_log('Jeevan Pluro: Consultation request could not be saved.');
                $errors['general'] = 'Your request could not be saved. Try again or call reception.';
                http_response_code(503);
            }
        } else {
            http_response_code(422);
        }
    }
} else {
    $requestedCentre = field($_GET, 'centre');
    $requestedTreatment = field($_GET, 'treatment');
    if (isset($bookableCentres[$requestedCentre])) {
        $form['centre'] = $requestedCentre;
    }
    if (isset($site['treatments'][$requestedTreatment])) {
        $form['treatment'] = $requestedTreatment;
    }
}

if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}
