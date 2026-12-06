<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

abstract class Controller
{
    // The class asked for, else the teacher's own class, else the first one.
    protected function pickClassroom(Collection $classrooms, mixed $id): ?Classroom
    {
        return $classrooms->firstWhere('id', (int) $id)
            ?? $classrooms->firstWhere('class_teacher_id', auth()->id())
            ?? $classrooms->first();
    }

    protected function csv(string $filename, array $header, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $header);

            foreach ($rows as $row) {
                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
