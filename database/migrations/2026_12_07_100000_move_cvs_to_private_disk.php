<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Les CV étaient stockés sur le disque public, donc lisibles sans connexion.
     * Les chemins en base (cv/xxx) restent identiques, seul le disque change.
     */
    public function up(): void
    {
        $this->move('public', 'local');
    }

    public function down(): void
    {
        $this->move('local', 'public');
    }

    private function move(string $from, string $to): void
    {
        $source = Storage::disk($from);
        $target = Storage::disk($to);

        foreach ($source->files('cv') as $path) {
            $target->writeStream($path, $source->readStream($path));

            // L'original n'est supprimé que si la copie est complète.
            if ($target->exists($path) && $target->size($path) === $source->size($path)) {
                $source->delete($path);
            } else {
                Log::warning("CV non déplacé : {$path}");
            }
        }
    }
};
