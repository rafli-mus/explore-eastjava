<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // Menyediakan $this->authorize('aksi', $model) yang memanggil Policy.
    use AuthorizesRequests;
}
