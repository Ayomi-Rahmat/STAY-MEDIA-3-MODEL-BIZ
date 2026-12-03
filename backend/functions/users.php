<?php

if (!defined('STAY_MEDIA_API')) {
  exit;
}

/*
|--------------------------------------------------------------------------
| Find User By Email
|--------------------------------------------------------------------------
*/

function user_find_by_email(PDO $pdo, string $email): ?array
{
  $stmt = $pdo->prepare("
        SELECT
            id,
            first_name,
            last_name,
            email,
            phone,
            password,
            role,
            email_verified_at,
            status,
            last_login_at,
            created_at,
            updated_at
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

  $stmt->execute([$email]);

  $user = $stmt->fetch();

  return $user ?: null;
}

/*
|--------------------------------------------------------------------------
| Find User By ID
|--------------------------------------------------------------------------
*/

function user_find_by_id(PDO $pdo, int $user_id): ?array
{
  $stmt = $pdo->prepare("
        SELECT
            id,
            first_name,
            last_name,
            email,
            phone,
            role,
            email_verified_at,
            status,
            last_login_at,
            created_at,
            updated_at
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

  $stmt->execute([$user_id]);

  $user = $stmt->fetch();

  return $user ?: null;
}

/*
|--------------------------------------------------------------------------
| Check Whether Email Exists
|--------------------------------------------------------------------------
*/

function user_exists_by_email(PDO $pdo, string $email): bool
{
  $stmt = $pdo->prepare("
        SELECT id
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

  $stmt->execute([$email]);

  return $stmt->fetch() !== false;
}

/*
|--------------------------------------------------------------------------
| Create Customer
|--------------------------------------------------------------------------
*/

function create_user(
  PDO $pdo,
  string $first_name,
  string $last_name,
  string $email,
  ?string $phone,
  string $password
): int {

  $password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
  );

  if ($password_hash === false) {
    throw new RuntimeException(
      'Unable to securely hash password.'
    );
  }

  $stmt = $pdo->prepare("
        INSERT INTO users
            (
                first_name,
                last_name,
                email,
                phone,
                password,
                role
            )
        VALUES
            (?, ?, ?, ?, ?, 'customer')
    ");

  $stmt->execute([
    $first_name,
    $last_name,
    $email,
    $phone,
    $password_hash
  ]);

  return (int) $pdo->lastInsertId();
}

/*
|--------------------------------------------------------------------------
| Update Last Login
|--------------------------------------------------------------------------
*/

function user_update_last_login(
  PDO $pdo,
  int $user_id
): void {

  $stmt = $pdo->prepare("
        UPDATE users
        SET last_login_at = CURRENT_TIMESTAMP
        WHERE id = ?
    ");

  $stmt->execute([
    $user_id
  ]);
}

/*
|--------------------------------------------------------------------------
| Mark Email As Verified
|--------------------------------------------------------------------------
*/

function user_mark_email_verified(
  PDO $pdo,
  int $user_id
): void {

  $stmt = $pdo->prepare("
        UPDATE users
        SET email_verified_at = CURRENT_TIMESTAMP
        WHERE id = ?
    ");

  $stmt->execute([
    $user_id
  ]);
}

/*
|--------------------------------------------------------------------------
| Update Customer Profile
|--------------------------------------------------------------------------
*/

function user_update_profile(
  PDO $pdo,
  int $user_id,
  string $first_name,
  string $last_name,
  ?string $phone
): void {

  $stmt = $pdo->prepare("
        UPDATE users
        SET
            first_name = ?,
            last_name = ?,
            phone = ?
        WHERE id = ?
    ");

  $stmt->execute([
    $first_name,
    $last_name,
    $phone,
    $user_id
  ]);
}

/*
|--------------------------------------------------------------------------
| Update Password
|--------------------------------------------------------------------------
*/

function user_update_password(
  PDO $pdo,
  int $user_id,
  string $password
): void {

  $password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
  );

  if ($password_hash === false) {
    throw new RuntimeException(
      'Unable to securely hash password.'
    );
  }

  $stmt = $pdo->prepare("
        UPDATE users
        SET password = ?
        WHERE id = ?
    ");

  $stmt->execute([
    $password_hash,
    $user_id
  ]);
}