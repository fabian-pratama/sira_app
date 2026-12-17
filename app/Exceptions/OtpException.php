<?php

namespace App\Exceptions;

use RuntimeException;

/** Kesalahan yang aman ditampilkan ke pengguna (OTP salah, kedaluwarsa, dll). */
class OtpException extends RuntimeException
{
}