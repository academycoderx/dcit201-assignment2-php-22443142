<?php 
//NAME : DAVID APPIAGYEI
// ID : 22443142
// QUESTION : 4
declare(strict_types = 1);

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

?>
