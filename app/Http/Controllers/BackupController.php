<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function backup()
    {
        $filename = "backup-" . date('Y-m-d-H-i-s') . ".sql";

        $command = "mysqldump --user="
            . env('DB_USERNAME')
            . " --password="
            . env('DB_PASSWORD')
            . " --host="
            . env('DB_HOST')
            . " "
            . env('DB_DATABASE');

        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename=$filename");

        passthru($command);
    }
}