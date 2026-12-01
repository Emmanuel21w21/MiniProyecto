
<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class TicketService
{
    public function guardar(UploadedFile $archivo): string
    {
        $ruta = $archivo->store('tickets', 'private');

        if ($ruta === false) {
            throw new RuntimeException(
                'No se pudo guardar el ticket privado.'
            );
        }

        return $ruta;
    }

    public function eliminar(?string $ruta): void
    {
        if ($ruta === null || $ruta === '') {
            return;
        }

        $disco = Storage::disk('private');

        if ($disco->exists($ruta) && ! $disco->delete($ruta)) {
            throw new RuntimeException(
                'No se pudo eliminar el ticket privado.'
            );
        }
    }
}
