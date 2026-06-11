<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    // Membatasi akses khusus Admin hanya untuk karyawan dengan jabatan Admin
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user->karyawan->status_karyawan === 'Selesai') {
            abort(403, 'Akses ditolak: Status karyawan sudah selesai.');
        }

        $isAdmin = $user->karyawan->detail->contains(function($d) {
            return isset($d->jabatan->nama_jabatan) && $d->jabatan->nama_jabatan === 'Admin';
        });

        if (!$isAdmin) {
            abort(403, 'Akses hanya untuk admin!');
        }

        return $next($request);
    }
}
