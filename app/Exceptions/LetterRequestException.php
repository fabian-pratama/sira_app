<?php

namespace App\Exceptions;

use RuntimeException;

/** Kesalahan alur surat yang aman ditampilkan ke admin (mis. pengajuan sudah diproses). */
class LetterRequestException extends RuntimeException
{
}